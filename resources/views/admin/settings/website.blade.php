@extends('admin.layouts.app')
@section('title', 'Settings')
@section('main')

<div class="p-2">
    <form action="{{ route('admin.settings.website') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Company Name</label>
                <input type="text" class="form-control" name="company_name" value="{{ $settings->company_name }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="{{ $settings->email }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Phone</label>
                <input type="text" class="form-control" name="phone" value="{{ $settings->phone }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Messenger</label>
                <input type="text" class="form-control" name="messenger" value="{{ $settings->messenger }}" placeholder="https://m.me/username">
            </div>
            <div class="col-md-4 mb-3">
                <label>Whatsapp</label>
                <input type="text" class="form-control" name="whatsapp" value="{{ $settings->whatsapp }}" placeholder="+880xxxxxxxxxx">
            </div>
            <div class="col-md-4 mb-3">
                <label>Telegram</label>
                <input type="text" class="form-control" name="telegram" value="{{ $settings->telegram }}" placeholder="https://t.me/username">
            </div>
        </div>
        <div class="mb-3">
            <label>Footer Text</label>
            <textarea name="footer_text" class="form-control">{{ $settings->footer_text }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div style="height: 80px; width:300px;">
                    @if($settings->company_logo)
                    <img src="{{ storage_url($settings->company_logo) }}" class="h-100 w-100 object-fit-scale">
                    @endif
                </div>
                <label>Company Logo</label>
                <input class="form-control" type="file" name="company_logo">
            </div>
            <div class="col-md-6 mb-3">
                <div style="height: 80px; width:300px;">
                    @if($settings->signature)
                    <img src="{{ storage_url($settings->signature) }}" class="h-100 w-100 object-fit-scale">
                    @endif
                </div>
                <label>Signature</label>
                <input class="form-control" type="file" name="signature">
            </div>
        </div>

        <div class="mb-3">
            <label>Company Color</label>
            <div class="d-flex">
                <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="company_color" id="greenRadio" value="text-cyan-500" {{$settings && $settings->company_color == 'text-cyan-500'? 'checked' : ''}}>
                    <div class="form-check-div rounded-sm border" for="greenRadio" style="height:36px; width:100px; background-color: #22c55e;"></div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="company_color" id="cyanRadio" value="text-cyan-500" {{$settings && $settings->company_color == 'text-cyan-500'? 'checked' : ''}}>
                    <div class="form-check-div rounded-sm border" for="cyanRadio" style="height:36px; width:100px; background-color: #06b6d4;"></div>
                </div>
            </div>
        </div>
        <button class="btn btn-primary">Update Settings</button>
    </form>
</div>

@endsection