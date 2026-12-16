@extends('adminlte::page')

@section('title', 'Ubah Role User')

@section('content_header')
    <h1>Ubah Role: {{ $user->username }}</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('management.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" class="form-control">
                @foreach($roles as $r)
                    <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            @error('role')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-theme-primary mt-2">Simpan</button>
        <a href="{{ route('management.users.index') }}" class="btn btn-theme-outline mt-2">Batal</a>
    </form>
@stop
