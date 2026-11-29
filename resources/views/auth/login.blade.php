<form method="POST" action="{{ route('login') }}" autocomplete="off">
    @csrf

    <div style="margin-bottom:12px;">
        <label for="username" style="display:block; margin-bottom:4px;">Username</label>
        <div style="display: flex; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 2px;">
            <i class="fa-solid fa-user" style="padding: 0 10px; color: #555;"></i>
            <input id="username" name="username" type="text" required autocomplete="new-username"
                   value="{{ old('username') }}"
                   style="width:100%; padding:6px; border:none; outline:none; background:transparent;">
        </div>
    </div>

    <div style="margin-bottom:12px;">
        <label for="password" style="display:block; margin-bottom:4px;">Password</label>
        <div style="display: flex; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 2px;">
            <i class="fa-solid fa-lock" style="padding: 0 10px; color: #555;"></i>
            <input id="password" name="password" type="password" required
                   style="width:100%; padding:6px; border:none; outline:none; background:transparent;" autocomplete="new-password">
        </div>
    </div>

    <div style="margin-bottom:12px;">
        <label style="display:flex; align-items:center;">
            <input id="remember_me" type="checkbox" name="remember" style="margin-right:6px;">
            <span style="font-size:14px;">Remember me</span>
        </label>
    </div>

    <div style="text-align:center;">
        <button type="submit"
                style="padding:6px 12px; background:#1e40af; color:white;
                       border:none; border-radius:4px; cursor:pointer;">
            Log in
        </button>
    </div>
</form>


