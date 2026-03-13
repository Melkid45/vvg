<div class="mb-3">
    <label class="form-label admin-login-label">
        {{ __('Email address') }}
    </label>

    {!! \Orchid\Screen\Fields\Input::make('email')
        ->type('email')
        ->required()
        ->tabindex(1)
        ->autofocus()
        ->autocomplete('email')
        ->inputmode('email')
        ->placeholder(__('Enter your email')) !!}
</div>

<div class="mb-3">
    <label class="form-label admin-login-label w-100">
        {{ __('Password') }}
    </label>

    {!! \Orchid\Screen\Fields\Password::make('password')
        ->required()
        ->autocomplete('current-password')
        ->tabindex(2)
        ->placeholder(__('Enter your password')) !!}
</div>

<div class="row g-3 align-items-center admin-login-actions">
    <div class="col-sm-6">
        <label class="form-check admin-login-check">
            <input type="hidden" name="remember">
            <input type="checkbox" name="remember" value="true"
                   class="form-check-input" {{ !old('remember') || old('remember') === 'true' ? 'checked' : '' }}>
            <span class="form-check-label">{{ __('Remember me') }}</span>
        </label>
    </div>
    <div class="col-sm-6">
        <button id="button-login" type="submit" class="btn btn-default btn-block admin-login-submit" tabindex="3">
            <x-orchid-icon path="bs.box-arrow-in-right" class="small me-2"/>
            {{ __('Sign in') }}
        </button>
    </div>
</div>
