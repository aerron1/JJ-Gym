<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Trainer;
use Carbon\Carbon;

class MemberController extends Controller
{
    /**
     * Display all members (for both admin/user if accessed via index()).
     */
    public function index()
    {
        $members = Member::all()->map(function ($member) {
            // Use payment date if available, otherwise registration date
            $startDate = $member->payment_date ?? $member->registration_date;
            $expiration = Carbon::parse($startDate)->addMonths((int)$member->plan);

            if ($member->payment_status === 'Pending') {
                $member->status = 'Pending';
            } elseif ($member->payment_status === 'Accepted' && $expiration->isPast()) {
                $member->status = 'Expired';
            } elseif ($member->payment_status === 'Accepted') {
                $member->status = 'Active';
            } else {
                $member->status = 'Unknown';
            }

            $member->expiration_date = $expiration->format('Y-m-d');
            return $member;
        });

        if (auth()->user()->role === 'admin') {
            return view('admin.member', compact('members'));
        } else {
            $trainers = Trainer::all();
            return view('user.dashboard', compact('members', 'trainers'));
        }
    }

    /**
     * Admin View: Member Management Page
     */
    public function adminIndex()
    {
        $members = Member::all()->map(function ($member) {
            $startDate = $member->payment_date ?? $member->registration_date;
            $expiration = Carbon::parse($startDate)->addMonths((int)$member->plan);

            if ($member->payment_status === 'Pending') {
                $member->status = 'Pending';
            } elseif ($member->payment_status === 'Accepted' && $expiration->isPast()) {
                $member->status = 'Expired';
            } elseif ($member->payment_status === 'Accepted') {
                $member->status = 'Active';
            } else {
                $member->status = 'Unknown';
            }

            $member->expiration_date = $expiration->format('Y-m-d');
            return $member;
        });

        return view('admin.members.index', compact('members'));
    }

    /**
     * User Dashboard View
     */
    public function userDashboard()
    {
        $members = Member::where('user_id', auth()->id())->get()->map(function ($member) {
            $startDate = $member->payment_date ?? $member->registration_date;
            $expiration = Carbon::parse($startDate)->addMonths((int)$member->plan);

            if ($member->payment_status === 'Pending') {
                $member->status = 'Pending';
            } elseif ($member->payment_status === 'Accepted' && $expiration->isPast()) {
                $member->status = 'Expired';
            } elseif ($member->payment_status === 'Accepted') {
                $member->status = 'Active';
            } else {
                $member->status = 'Unknown';
            }

            $member->expiration_date = $expiration->format('Y-m-d');
            return $member;
        });

        $trainers = Trainer::whereDoesntHave('currentAttendance')->get();
        return view('user.dashboard', compact('members', 'trainers'));
    }

    /**
     * Store a newly created member.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string',
            'registration_date' => 'required|date',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'plan' => 'required|integer|min:1',
            'service' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['payment_status'] = 'Pending';
        $data['user_id'] = auth()->id();

        Member::create($data);

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.members.index')->with('success', 'Member added successfully!');
        } else {
            return redirect()->route('user.dashboard')->with('success', 'Member added successfully!');
        }
    }

    /**
     * Accept payment and activate member.
     */
    public function acceptPayment($id)
    {
        $member = Member::findOrFail($id);
        $member->payment_status = 'Accepted';
        $member->payment_date = now(); // Track when payment was accepted
        $member->save();

        return redirect()->back()->with('success', 'Payment accepted successfully!');
    }

    /**
     * Show the edit modal for a specific member.
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return response()->json($member);
    }

    /**
     * Update a member record.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|string',
            'registration_date' => 'required|date',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'plan' => 'required|integer|min:1',
            'service' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $member = Member::findOrFail($id);
        $member->update($request->only([
            'name', 'gender', 'registration_date', 'contact_number', 'address', 'plan', 'service', 'total_amount'
        ]));

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.members.index')->with('success', 'Member updated successfully!');
        } else {
            return redirect()->route('user.dashboard')->with('success', 'Member updated successfully!');
        }
    }

    /**
     * Delete a member record.
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->back()->with('success', 'Member deleted successfully!');
    }
}
