<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Plan;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('plan')->latest()->get();
        $plans = Plan::all();
        
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $totalRevenue = Member::whereHas('plan')->with('plan')->get()->sum(function($member) {
            return $member->plan ? $member->plan->price : 0;
        });

        return view('dashboard', compact('members', 'plans', 'totalMembers', 'activeMembers', 'totalRevenue'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20',
            'join_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'plan_id' => 'nullable|exists:plans,id'
        ]);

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
            'plan_id' => 'nullable|exists:plans,id'
        ]);

        $member->update($validated);

        return redirect()->back()->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->back()->with('success', 'Member deleted successfully!');
    }
}