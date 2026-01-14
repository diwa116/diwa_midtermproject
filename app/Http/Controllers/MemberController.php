<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('plan');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->get();
        $plans = Plan::all();

        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $totalRevenue = Member::with('plan')
            ->get()
            ->sum(fn ($member) => $member->plan?->price ?? 0);

        return view('dashboard', compact(
            'members',
            'plans',
            'totalMembers',
            'activeMembers',
            'totalRevenue'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'join_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'plan_id' => 'nullable|exists:plans,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('members-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        Member::create($validated);

        return redirect()->back()->with('success', 'Member added successfully!');
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required|string|max:20',
            'join_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'plan_id' => 'nullable|exists:plans,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        if ($request->hasFile('photo')) {
            if($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $photoPath = $request->file('photo')->store('member-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        $member->update($validated);

        return redirect()->back()->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->back()->with('success', 'Member succesfully moved to trash.');
    }

    public function trash()
    {
        $members = Member::onlyTrashed()
            ->with('plan')
            ->latest('deleted_at')
            ->get();

        $plans = Plan::all();

        return view('trash', compact('members', 'plans'));
    }

    public function restore($id)
    {
        $member = Member::withTrashed()->findOrFail($id);
        $member->restore();

        return redirect()->route('members.trash')->with('success', 'Member restored successfully.');
    }

    public function forceDelete($id)
    {
        $member = Member::withTrashed()->findOrFail($id);

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->forceDelete();

        return redirect()->route('members.trash')->with('success', 'Member permanently deleted.');
    }

    public function export(Request $request)
    {
        $query = Member::with('plan');

        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->get();

        $filename = 'members_export_' . date('Y-m-d_His') . '.pdf';

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Members Export</title>
            <style>
                body {
                    font-family: DejaVu Sans, Arial, sans-serif;
                    background-color: #f4f3ff;
                    padding: 30px;
                }

                .container {
                    background: #ffffff;
                    border-radius: 20px;
                    padding: 30px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
                }

                .header {
                    text-align: center;
                    padding: 25px;
                    border-radius: 16px;
                    background: linear-gradient(135deg, #7c3aed, #ec4899);
                    color: #ffffff;
                    margin-bottom: 30px;
                }

                .header h1 {
                    margin: 0;
                    font-size: 28px;
                    font-weight: 800;
                    letter-spacing: 0.5px;
                }

                .header p {
                    margin-top: 8px;
                    font-size: 14px;
                    opacity: 0.95;
                }

                .stats {
                    display: table;
                    width: 100%;
                    margin-bottom: 25px;
                }

                .stat-box {
                    display: table-cell;
                    background: #f5f3ff;
                    border-radius: 14px;
                    padding: 15px;
                    text-align: center;
                    border: 1px solid #e9d5ff;
                }

                .stat-title {
                    font-size: 12px;
                    color: #6b21a8;
                    font-weight: bold;
                    text-transform: uppercase;
                }

                .stat-value {
                    font-size: 20px;
                    font-weight: 800;
                    color: #4c1d95;
                    margin-top: 6px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }

                thead th {
                    background: linear-gradient(135deg, #8b5cf6, #ec4899);
                    color: #ffffff;
                    padding: 14px;
                    font-size: 13px;
                    text-align: left;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                }

                tbody td {
                    padding: 12px;
                    font-size: 13px;
                    border-bottom: 1px solid #e5e7eb;
                }

                tbody tr:nth-child(even) {
                    background-color: #faf5ff;
                }

                .status-active {
                    color: #16a34a;
                    font-weight: bold;
                }

                .status-inactive {
                    color: #dc2626;
                    font-weight: bold;
                }

                .footer {
                    margin-top: 30px;
                    padding: 15px;
                    border-radius: 14px;
                    background: #f5f3ff;
                    text-align: center;
                    font-weight: bold;
                    color: #4c1d95;
                }
            </style>
        </head>
        <body>

        <div class="container">

            <div class="header">
                <h1>VillyFit Members Report</h1>
                <p>
                    Exported on ' . date('F d, Y \\a\\t h:i A') . '<br>
                    Total Members: ' . $members->count() . '
                </p>
            </div>

            <div class="stats">
                <div class="stat-box">
                    <div class="stat-title">Total Records</div>
                    <div class="stat-value">' . $members->count() . '</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
        ';

        $number = 1;
        foreach ($members as $member) {
            $statusClass = $member->status === 'active' ? 'status-active' : 'status-inactive';

            $html .= '
                <tr>
                    <td>' . $number++ . '</td>
                    <td>' . htmlspecialchars($member->name) . '</td>
                    <td>' . htmlspecialchars($member->email) . '</td>
                    <td>' . htmlspecialchars($member->phone) . '</td>
                    <td>' . htmlspecialchars($member->join_date) . '</td>
                    <td class="' . $statusClass . '">' . ucfirst($member->status) . '</td>
                    <td>' . htmlspecialchars(optional($member->plan)->name ?? 'No Plan') . '</td>
                    <td>' . $member->created_at->format('Y-m-d H:i') . '</td>
                </tr>
            ';
        }

        $html .= '
                </tbody>
            </table>

            <div class="footer">
                © ' . date('Y') . ' VillyFit — Gym Management System
            </div>

        </div>
        </body>
        </html>';


        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}