@extends('layouts.app')

@section('title', 'Создание заявки')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Создание заявки</div>
            <div class="card-body">
                <form method="POST" action="{{ route('create-request') }}">
                    @csrf
                    <div class="form-group">
                        <label for="address">Адрес</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" required></textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="contact_details">Контактные данные</label>
                        <input type="tel" class="form-control @error('contact_details') is-invalid @enderror" id="contact_details" name="contact_details" required>
                        @error('contact_details')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="desired_date">Желаемая дата</label>
                        <input type="date" class="form-control @error('desired_date') is-invalid @enderror" id="desired_date" name="desired_date" required>
                        @error('desired_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="desired_time">Желаемое время</label>
                        <input type="time" class="form-control @error('desired_time') is-invalid @enderror" id="desired_time" name="desired_time" required>
                        @error('desired_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="service_type">Вид услуги</label>
                        <select class="form-control @error('service_type') is-invalid @enderror" id="service_type" name="service_type" required>
                            <option value="общий клининг">Общий клининг</option>
                            <option value="генеральная уборка">Генеральная уборка</option>
                            <option value="послестроительная уборка">Послестроительная уборка</option>
                            <option value="химчистка ковров и мебели">Химчистка ковров и мебели</option>
                            <option value="Иная услуга">Иная услуга</option>
                        </select>
                        @error('service_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group" id="other_service_description_group" style="display: none;">
                        <label for="other_service_description">Описание другой услуги</label>
                        <textarea class="form-control @error('other_service_description') is-invalid @enderror" id="other_service_description" name="other_service_description"></textarea>
                        @error('other_service_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="payment_type">Тип оплаты</label>
                        <select class="form-control @error('payment_type') is-invalid @enderror" id="payment_type" name="payment_type" required>
                            <option value="наличные">Наличные</option>
                            <option value="банковская карта">Банковская карта</option>
                        </select>
                        @error('payment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#service_type').change(function() {
            if ($(this).val() === 'Иная услуга') {
                $('#other_service_description_group').show();
            } else {
                $('#other_service_description_group').hide();
            }
        });
    });
</script>
@endsection