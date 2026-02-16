@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit User') }} - {{ $user->name }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-3">
                            <label for="name">{{ __('Name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="email">{{ __('Email') }}</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
                            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="plan">{{ __('Plan') }}</label>
                            <select name="plan" id="plan" class="form-control" required>
                                <option value="free" {{ $user->plan === 'free' ? 'selected' : '' }}>{{ __('Free') }}</option>
                                <option value="starter" {{ $user->plan === 'starter' ? 'selected' : '' }}>{{ __('Starter') }}</option>
                                <option value="professional" {{ $user->plan === 'professional' ? 'selected' : '' }}>{{ __('Professional') }}</option>
                                <option value="enterprise" {{ $user->plan === 'enterprise' ? 'selected' : '' }}>{{ __('Enterprise') }}</option>
                            </select>
                            @error('plan')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="cards_limit">{{ __('Cards Limit') }}</label>
                            <input type="number" name="cards_limit" id="cards_limit" class="form-control" value="{{ $user->cards_limit }}" required min="0">
                            @error('cards_limit')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
