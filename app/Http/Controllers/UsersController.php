<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\Mahasiswa;
use App\DataTables\UsersDataTable;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('pages.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);
        $validated['is_aktive'] = $request->has('is_aktive');

        $user = User::create($validated);

        if ($user->role === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'npm'     => $user->npm,
                'name'    => $user->name,
                'email'   => $user->email,
                'nohp'    => $user->nohp,
                'prodi'   => $user->prodi,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Data Pengguna berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // return view('pages.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('pages.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_aktive'] = $request->has('is_aktive');

        $user->update($validated);

        if ($user->role === 'mahasiswa') {
            Mahasiswa::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'npm'   => $user->npm,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'nohp'  => $user->nohp,
                    'prodi' => $user->prodi,
                ]
            );
        }

        return redirect()->route('users.index')->with('success', 'Data Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->role === 'mahasiswa') {
            Mahasiswa::where('user_id', $user->id)->delete();
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Data Pengguna berhasil dihapus.');
    }

    /**
     * Reset user password to default ("ubahsaya").
     */
    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('ubahsaya'),
        ]);

        Alert::success('Berhasil', 'Password pengguna ' . $user->name . ' berhasil direset menjadi "ubahsaya".')->autoclose(3000)->toToast();

        return redirect()->route('users.index');
    }
}
