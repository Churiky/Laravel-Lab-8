{{-- filepath: resources/views/users/index.blade.php --}}
@extends('layouts.app')
@section('content')
    <h2>Danh sách User và Profile</h2>
    <table class="modern-table">
        <tr>
            <th>Tên</th>
            <th>Email</th>
            <th>Địa chỉ</th>
            <th>Điện thoại</th>
        </tr>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->profile->address ?? 'Chưa có' }}</td>
            <td>{{ $u->profile->phone ?? 'Chưa có' }}</td>
        </tr>
        @endforeach
    </table>
@endsection