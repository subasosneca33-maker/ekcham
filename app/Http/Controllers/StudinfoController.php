<?php

namespace App\Http\Controllers;

use App\Models\Studinfo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudinfoController extends Controller
{
	public function index(): View
	{
		$students = Studinfo::latest()->get();

		return view('studinfos.index', compact('students'));
	}

	public function create(): View
	{
		return view('studinfos.create');
	}

	public function store(Request $request): RedirectResponse
	{
		$validated = $this->validateStudent($request);

		if ($request->hasFile('photo')) {
			$validated['photo'] = $this->storePhoto($request->file('photo'), $validated['student_no'], $validated['full_name']);
		}

		Studinfo::create($validated);

		return redirect()->route('studinfos.index')->with('success', 'Record Added Successfully');
	}

	public function show(Studinfo $studinfo): View
	{
		return view('studinfos.show', compact('studinfo'));
	}

	public function edit(Studinfo $studinfo): View
	{
		return view('studinfos.edit', compact('studinfo'));
	}

	public function update(Request $request, Studinfo $studinfo): RedirectResponse
	{
		$validated = $this->validateStudent($request, $studinfo->id);

		if ($request->hasFile('photo')) {
			$this->deletePhoto($studinfo->photo);
			$validated['photo'] = $this->storePhoto($request->file('photo'), $validated['student_no'], $validated['full_name']);
		}

		$studinfo->update($validated);

		return redirect()->route('studinfos.index')->with('success', 'Record Updated Successfully');
	}

	public function destroy(Studinfo $studinfo): RedirectResponse
	{
		$this->deletePhoto($studinfo->photo);
		$studinfo->delete();

		return redirect()->route('studinfos.index')->with('success', 'Record Deleted Successfully');
	}

	private function validateStudent(Request $request, ?int $studentId = null): array
	{
		return $request->validate([
			'student_no' => ['required', 'string', 'max:50', Rule::unique('students', 'student_no')->ignore($studentId)],
			'full_name' => ['required', 'string', 'max:255'],
			'course' => ['required', 'string', 'max:255'],
			'age' => ['required', 'integer', 'min:1', 'max:120'],
			'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
		]);
	}

	private function storePhoto($photo, string $studentNo, string $fullName): string
	{
		$directory = public_path('student-photos');
		File::ensureDirectoryExists($directory);

		$filename = Str::slug($studentNo.'-'.$fullName).'-'.Str::random(8).'.'.$photo->getClientOriginalExtension();
		$photo->move($directory, $filename);

		return 'student-photos/'.$filename;
	}

	private function deletePhoto(?string $photoPath): void
	{
		if (! $photoPath) {
			return;
		}

		$fullPath = public_path($photoPath);

		if (File::exists($fullPath)) {
			File::delete($fullPath);
		}
	}
}
