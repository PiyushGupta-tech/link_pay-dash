@extends('user.layout.auth')

@section('content')
    <p class="text-muted small mb-2">Admin login — use your admin credentials.</p>
    <form class="forms-sample" id="loginform">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Email or Mobile No.</label>
            <input type="text" class="form-control" id="username" name="username"
                placeholder="Email or Mobile No" required autocomplete="username">
        </div>
        <div class="mb-3">
            <label for="userPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="userPassword" name="password"
                autocomplete="current-password" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <button type="button" class="btn btn-primary" id="toggleReferralCodeAdmin" aria-expanded="false">
                <i class="fas fa-tag mr-1"></i> Have a referral code?
            </button>
            <div id="referralCodeWrapAdmin" class="mt-2" style="display: none;">
                <label for="referral_code" class="form-label small mb-1">Referral code (optional)</label>
                <input type="text" class="form-control form-control-sm" id="referral_code" name="referral_code"
                    placeholder="Enter referral code (e.g. LP001, REF20CODE)" autocomplete="off">
            </div>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary w-100" type="submit">Sign in</button>
        </div>

        <hr class="my-3">
        <p class="small text-muted mb-1">Merchant?</p>
        <a href="{{ url('/login') }}" class="btn btn-primary">Merchant Login</a>
    </form>
@endsection

@section('js')
    <script>
        $(function() {
            $('#toggleReferralCodeAdmin').on('click', function(e) {
                e.preventDefault();
                var wrap = $('#referralCodeWrapAdmin');
                wrap.slideToggle(200);
                $(this).attr('aria-expanded', wrap.is(':visible'));
            });
            var params = new URLSearchParams(window.location.search);
            var ref = params.get('ref');
            if (ref && ref.trim()) {
                $('#referral_code').val(ref.trim());
                $('#referralCodeWrapAdmin').show();
                $('#toggleReferralCodeAdmin').attr('aria-expanded', 'true');
            }
        });
        $("#loginform").validate({
            rules: {
                username: { required: true },
                password: { required: true, minlength: 6 }
            },
            messages: {
                username: { required: "Please enter your email or mobile." },
                password: { required: "Please enter your password.", minlength: "Password must be at least 6 characters." }
            },
            submitHandler: function(form) {
                var submitBtn = $(form).find('button[type=submit]');
                submitBtn.prop('disabled', true).html('Signing in...');
                var formData = new FormData(form);
                var refCode = $('#referral_code').val();
                if (refCode) formData.set('referral_code', refCode);
                $.ajax({
                    type: 'POST',
                    url: "{{ url('/admin/login') }}",
                    data: formData,
                    contentType: false,
                    cache: false,
                    processData: false,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    success: function(response) {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                            return;
                        }
                        if (response.status === 1 || response.message) {
                            Swal.fire({ title: 'Success', text: response.message || 'Login successful', icon: 'success' }).then(function() {
                                if (response.redirect) window.location.href = response.redirect;
                            });
                            return;
                        }
                        submitBtn.prop('disabled', false).html('Sign in');
                    },
                    error: function(xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Login failed. Please try again.';
                        Swal.fire({ title: 'Error', text: msg, icon: 'error' });
                        submitBtn.prop('disabled', false).html('Sign in');
                    }
                });
            }
        });
    </script>
@endsection
