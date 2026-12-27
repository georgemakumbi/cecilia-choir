<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveMemberRequest;
use App\Models\Member;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberController extends Controller
{
    /** @var list<string> */
    private const STATUSES = ['active', 'inactive', 'suspended'];

    /** @var list<string> */
    private const VOICE_SECTIONS = ['Soprano', 'Alto', 'Tenor', 'Bass', 'Not sure'];

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Member::class);

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $voiceSection = (string) $request->query('voice_section', '');

        $members = Member::query()
            ->with('membershipApplication:id,application_number')
            ->when(in_array($status, self::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->when(in_array($voiceSection, self::VOICE_SECTIONS, true), fn ($query) => $query->where('voice_section', $voiceSection))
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
            'statuses' => self::STATUSES,
            'voiceSections' => self::VOICE_SECTIONS,
            'selectedStatus' => in_array($status, self::STATUSES, true) ? $status : '',
            'selectedVoiceSection' => in_array($voiceSection, self::VOICE_SECTIONS, true) ? $voiceSection : '',
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Member::class);

        return view('admin.members.form', [
            'member' => null,
            'statuses' => self::STATUSES,
            'voiceSections' => self::VOICE_SECTIONS,
        ]);
    }

    public function store(SaveMemberRequest $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validated();
        $data['email'] = Str::lower(trim((string) $data['email']));
        $data['member_number'] = $this->newMemberNumber();

        $member = Member::query()->create($data);
        $audit->record('member.created', $request->user(), $member, [], [
            'member_number' => $member->member_number,
            'voice_section' => $member->voice_section,
            'status' => $member->status,
            'source' => 'manual',
        ]);

        return redirect()->route('admin.members.show', $member)->with('status', 'Member record created.');
    }

    public function show(Member $member): View
    {
        $this->authorize('view', $member);
        $member->load('membershipApplication');

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $this->authorize('update', $member);

        return view('admin.members.form', [
            'member' => $member,
            'statuses' => self::STATUSES,
            'voiceSections' => self::VOICE_SECTIONS,
        ]);
    }

    public function update(SaveMemberRequest $request, Member $member, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validated();
        $data['email'] = Str::lower(trim((string) $data['email']));
        $oldValues = $member->only(['full_name', 'email', 'phone', 'voice_section', 'status']);
        $previousStatus = $member->status;

        $member->update($data);

        $action = $previousStatus !== $member->status ? 'member.status_changed' : 'member.updated';
        $audit->record($action, $request->user(), $member, $oldValues, $member->only(['full_name', 'email', 'phone', 'voice_section', 'status']));

        return redirect()->route('admin.members.show', $member)->with('status', 'Member record updated.');
    }

    public function destroy(Request $request, Member $member, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('delete', $member);

        $audit->record('member.deleted', $request->user(), $member, [
            'member_number' => $member->member_number,
            'status' => $member->status,
        ]);
        $member->delete();

        return redirect()->route('admin.members.index')->with('status', 'Member record archived.');
    }

    private function newMemberNumber(): string
    {
        do {
            $number = 'SCC-'.now()->format('Y').'-'.Str::upper(Str::random(10));
        } while (Member::withTrashed()->where('member_number', $number)->exists());

        return $number;
    }
}
