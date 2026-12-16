<?php

namespace App\Http\Controllers;

use App\Support\Leads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Contact + landing page enquiries: list with status filters, status/notes, bulk actions, delete. */
class LeadAdminController extends Controller
{
    public function contacts(Request $request)
    {
        return $this->index($request, 'contacts');
    }

    public function landing(Request $request)
    {
        return $this->index($request, 'forms');
    }

    private function index(Request $request, string $source)
    {
        $filter = (string) $request->query('status', 'inbox');
        $tabs = array_merge(['inbox' => 'Inbox'], array_map(fn ($s) => $s['label'], Leads::STATUSES), ['all' => 'All']);
        if (!isset($tabs[$filter])) $filter = 'inbox';

        $q = DB::table($source)->orderByDesc('id');
        if (Leads::hasStatus($source)) {
            if ($filter === 'inbox') {
                $q->where(fn ($w) => $w->whereNull('status')->orWhere('status', '!=', 'spam'));
            } elseif ($filter !== 'all') {
                $q->where('status', $filter);
            }
        }
        $rows = $q->get();
        $counts = Leads::counts($source);
        $undated = DB::table($source)->whereNull('created_at')->count();
        $months = $this->months($source);
        $meta = Leads::SOURCES[$source];
        $ranges = $undated ? $this->undatedRanges($source) : [];

        return view('admin.leads', compact('rows', 'counts', 'filter', 'tabs', 'source', 'meta', 'undated', 'months', 'ranges'));
    }

    /**
     * For enquiries saved without a date, the closest dates we can be sure of: ids only go up, so an undated
     * enquiry arrived after the nearest dated one before it and before the nearest dated one after it.
     * Returns [id => 'After 17 Feb 2025' | 'Between 3 Mar 2025 and 9 Apr 2025' | 'Before 1 Jan 2025'].
     */
    private function undatedRanges(string $source): array
    {
        $all = DB::table($source)->orderBy('id')->get(['id', 'created_at']);
        $fmt = fn ($d) => \Carbon\Carbon::parse($d)->format('j M Y');
        $prev = [];
        $last = null;
        foreach ($all as $r) {
            if ($r->created_at) $last = $r->created_at;
            else $prev[$r->id] = $last;
        }
        $out = [];
        $next = null;
        foreach ($all->reverse() as $r) {
            if ($r->created_at) { $next = $r->created_at; continue; }
            $a = $prev[$r->id] ?? null;
            $out[$r->id] = $a && $next ? 'Between ' . $fmt($a) . ' and ' . $fmt($next)
                : ($a ? 'After ' . $fmt($a) : ($next ? 'Before ' . $fmt($next) : ''));
        }
        return $out;
    }

    /** Distinct months that have leads, newest first: ['2026-10' => 'October 2026'] (for the Excel download). */
    private function months(string $source): array
    {
        return DB::table($source)->whereNotNull('created_at')->orderByDesc('created_at')->pluck('created_at')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->format('Y-m'))->unique()
            ->mapWithKeys(fn ($m) => [$m => \Carbon\Carbon::createFromFormat('Y-m-d', $m . '-01')->format('F Y')])->all();
    }

    /** Save status and/or notes for one enquiry (AJAX from the detail popup). */
    public function update(Request $request, string $source, int $id)
    {
        abort_unless(Leads::valid($source) && Leads::hasStatus($source), 404);
        $data = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Leads::STATUSES))],
            'notes'  => ['nullable', 'string', 'max:5000'],
        ]);
        $row = DB::table($source)->where('id', $id)->first();
        abort_unless($row, 404);

        $changes = [];
        if ($request->has('status') && $data['status'] !== $row->status) {
            $changes['status'] = $data['status'];
            $changes['status_changed_at'] = now();
        }
        if ($request->has('notes')) $changes['notes'] = trim((string) ($data['notes'] ?? '')) ?: null;
        if ($changes) DB::table($source)->where('id', $id)->update($changes);
        Leads::flush();

        $status = $changes['status'] ?? $row->status;
        return response()->json([
            'ok' => true,
            'status' => $status,
            'label' => Leads::label($status),
            'class' => Leads::badgeClass($status),
            'counts' => Leads::counts($source),
        ]);
    }

    /** Apply a status to, or delete, several enquiries at once. */
    public function bulk(Request $request, string $source)
    {
        abort_unless(Leads::valid($source), 404);
        $data = $request->validate([
            'ids'    => ['required', 'array', 'max:2000'],
            'ids.*'  => ['integer'],
            'action' => ['required', Rule::in(array_merge(array_keys(Leads::STATUSES), ['delete']))],
        ]);
        $q = DB::table($source)->whereIn('id', $data['ids']);
        if ($data['action'] === 'delete') {
            $n = $q->delete();
            $msg = $n . ' ' . ($n === 1 ? 'enquiry' : 'enquiries') . ' deleted.';
        } else {
            abort_unless(Leads::hasStatus($source), 404);
            $n = $q->update(['status' => $data['action'], 'status_changed_at' => now()]);
            $msg = $n . ' ' . ($n === 1 ? 'enquiry' : 'enquiries') . ' marked as ' . Leads::label($data['action']) . '.';
        }
        return redirect()->back()->with('msg', $msg);
    }

    public function destroy(Request $request, string $source, int $id)
    {
        abort_unless(Leads::valid($source), 404);
        DB::table($source)->where('id', $id)->delete();
        if ($request->expectsJson()) return response()->json(['ok' => true, 'counts' => Leads::counts($source)]);
        return redirect()->back()->with('msg', 'Enquiry deleted.');
    }
}
