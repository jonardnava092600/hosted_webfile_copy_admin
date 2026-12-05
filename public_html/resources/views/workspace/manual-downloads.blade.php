<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Student Manual Downloads · iServe</title><link rel="stylesheet" href="/staff.css"><script src="/staff.js" defer></script></head><body><main class="print-page"><div class="brand"><img src="/staff-assets/afaaeb1608414bb233036355bd45d485ad6921e0.png" alt="University crest">iServe · CSLD</div><a class="button" href="/workspace">Back to Dashboard</a><h1>Student Manual Download Report</h1><p>Records each authorized download request for the official UCU student manual. A download request is recorded when a student requests the file; it is not confirmation that the document was read.</p><div class="table-wrap"><table><thead><tr><th>#</th><th>Student</th><th>Student ID</th><th>Unit</th><th>Requested At</th></tr></thead><tbody>
@php $total=0; @endphp
@forelse($downloads as $entry)
@php $total++; @endphp
<tr><td>{{ $total }}</td><td>{{ $entry->name ?? '—' }}</td><td>{{ $entry->student_id ?? '—' }}</td><td>{{ ucfirst($entry->role ?? '—') }}</td><td>{{ \Carbon\Carbon::parse($entry->created_at)->format('M j, Y g:i A') }}</td></tr>
@empty
<tr><td colspan="5" class="empty">No student manual download requests have been recorded.</td></tr>
@endforelse
</tbody></table></div>
<div class="summary-line"><strong>Total recorded download requests: {{ $downloads->total() }}</strong></div>
<p class="muted" style="margin-top:16px">Distinguish recorded download requests from confirmed readership: a file download is logged when the student requests the document through this portal; readership must be confirmed separately through the student portal or class advisers.</p></main></body></html>
