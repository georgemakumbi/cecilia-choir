<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Member::class);

        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $validStatuses = ['active', 'inactive', 'suspended'];

        $members = Member::query()
            ->with('membershipApplication:id,application_number')
            ->when(in_array($status, $validStatuses, true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('member_number', 'like', '%'.$search.'%')
                    ->orWhere('full_name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            }))
            ->orderByDesc('joined_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.members.index', [
            'members' => $members,
            'statuses' => $validStatuses,
            'selectedStatus' => in_array($status, $validStatuses, true) ? $status : '',
            'search' => $search,
        ]);
    }

    public function show(Member $member): View
    {
        $this->authorize('view', $member);
        $member->load('membershipApplication');

        return view('admin.members.show', compact('member'));
    }
}
