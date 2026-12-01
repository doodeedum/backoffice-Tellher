@extends('admin.layouts.app')

@section('title', 'Tellher')
@section('page-heading', 'Profil Admin')

@section('content')

<style>
    .profile-page {
        color: #51464a;
    }

    .profile-heading {
        margin-bottom: 25px;
    }

    .profile-heading h2 {
        font-size: 27px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .profile-heading p {
        color: #95868b;
        font-size: 13px;
        line-height: 1.7;
    }

    .profile-card {
        background: white;
        border: 1px solid #eadfe2;
        border-radius: 14px;
        padding: 28px;
        max-width: 850px;
    }

    .profile-card h3 {
        font-size: 18px;
        font-weight: 500;
        margin-bottom: 7px;
    }

    .profile-description {
        color: #a39499;
        font-size: 12px;
        margin-bottom: 25px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #f4e4e8;
        color: #c56b8b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .profile-role {
        display: inline-block;
        background: #f7e8ec;
        color: #b66b86;
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 11px;
        margin-bottom: 25px;
    }

    .profile-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .profile-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .profile-field label {
        font-size: 12px;
        color: #6f6267;
    }

    .profile-field input {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #eadfe2;
        background: #faf7f5;
        border-radius: 8px;
        padding: 13px 14px;
        font-size: 13px;
        color: #51464a;
        outline: none;
    }

    .profile-field input:focus {
        border-color: #c9859e;
        background: white;
    }

    .profile-error {
        color: #c03950;
        font-size: 11px;
    }

    .profile-message {
        background: #edf4ea;
        color: #617d58;
        padding: 13px 15px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 25px;
    }

    .profile-save {
        background: #454343;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 22px;
        font-size: 12px;
        cursor: pointer;
    }

    .profile-save:hover {
        background: #62585b;
    }

    @media (max-width: 650px) {
        .profile-form {
            grid-template-columns: 1fr;
        }

        .profile-card {
            padding: 20px;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h2>Profil & Akun Administrator</h2>

        <p>
            Kelola informasi akun administrator
            yang digunakan untuk mengakses dashboard TellHer.
        </p>
    </div>

    <div class="profile-card">

        <div class="profile-avatar">
            {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
        </div>

        <h3>{{ $admin->name }}</h3>

        <div class="profile-role">
            Administrator TellHer
        </div>

        @if (session('success'))
            <div class="profile-message">
                {{ session('success') }}
            </div>
        @endif

        <h3>Informasi Profil</h3>

        <p class="profile-description">
            Perbarui informasi akun administrator kamu.
        </p>

        <form
            action="{{ route('admin.profile.update') }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="profile-form">

                <div class="profile-field">
                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $admin->name) }}"
                        required
                    >

                    @error('name')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label>Alamat Email</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        required
                    >

                    @error('email')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label>Role Akun</label>

                    <input
                        type="text"
                        value="{{ ucfirst($admin->role ?? 'admin') }}"
                        readonly
                    >
                </div>

                <div class="profile-field">
                    <label>ID Administrator</label>

                    <input
                        type="text"
                        value="TH-ADM-{{ str_pad($admin->id, 5, '0', STR_PAD_LEFT) }}"
                        readonly
                    >
                </div>

            </div>

            <div class="profile-actions">
                <button type="submit" class="profile-save">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
