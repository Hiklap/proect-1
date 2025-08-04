@extends('layouts.app')

@section('title', 'Админка')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">Админка</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Адрес</th>
                            <th>Дата и время</th>
                            <th>Вид услуги</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                        <tr>
                            <td>{{ $request->id }}</td>
                            <td>{{ $request->user->full_name }}</td>
                            <td>{{ $request->address }}</td>
                            <td>{{ $request->desired_date }} {{ $request->desired_time }}</td>
                            <td>{{ $request->service_type }}</td>
                            <td>{{ $request->status }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.update-status', $request->id) }}" style="display: inline-block;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="новая заявка" {{ $request->status == 'новая заявка' ? 'selected' : '' }}>Новая заявка</option>
                                        <option value="услуга оказана" {{ $request->status == 'услуга оказана' ? 'selected' : '' }}>Услуга оказана</option>
                                        <option value="услуга отменена" {{ $request->status == 'услуга отменена' ? 'selected' : '' }}>Услуга отменена</option>
                                    </select>
                                    @if($request->status == 'услуга отменена')
                                    <input type="text" name="rejection_reason" value="{{ $request->rejection_reason }}" placeholder="Причина отклонения">
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
            @csrf
            <button type="submit" class="btn btn-danger mt-3">Выйти</button>
        </form>
    </div>
</div>
@endsection