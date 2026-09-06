<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index()
    {
        return view('admin.members.index', [
            'members' => Member::query()
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('role', 'like', "%{$term}%")))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.members.form', ['member' => new Member()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request);

        Member::create($data);

        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.form', ['member' => $member]);
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $this->validated($request);

        if (! empty($data['remove_image'])) {
            $this->deleteImage($member->image);
            $data['image'] = null;
        } elseif ($newImage = $this->resolveImage($request)) {
            $this->deleteImage($member->image);
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        unset($data['remove_image']);
        $member->update($data);

        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $this->deleteImage($member->image);
        $member->delete();

        return back()->with('success', 'Pengurus berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'is_leader' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
            'remove_image' => ['nullable', 'boolean'],
        ];

        $data = $request->validate($rules);
        unset($data['image_file'], $data['image_url']);

        return $data;
    }

    private function resolveImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $request->file('image_file')->store('members', 'public');
        }

        return $request->input('image_url') ?: null;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
