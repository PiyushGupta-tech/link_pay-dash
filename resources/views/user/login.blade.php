@extends('user.layout.auth') {{-- EXTENDS THE NEW AUTH LAYOUT --}}

@section('content')
    <p class="text-muted small mb-2">Member / Merchant login — you will see only your dashboard and your referred merchants.</p>
    <form class="forms-sample" id="loginform">
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label">Merchant ID or Email</label>
            <input type="text" class="form-control" id="username" name="username"
                placeholder="Enter your email or Merchant ID" required autocomplete="username">
        </div>
        <div class="mb-3">
            <label for="userPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="userPassword" name="password"
                autocomplete="current-password" placeholder="Enter your password" required>
        </div>
        <div class="mb-3">
            <button type="button" class="btn btn-primary" id="toggleReferralCode" aria-expanded="false">
                <i class="fas fa-tag mr-1"></i> Have a referral code?
            </button>
            <div id="referralCodeWrap" class="mt-2" style="display: none;">
                <label for="referral_code" class="form-label small mb-1">Referral code (optional)</label>
                <input type="text" class="form-control form-control-sm" id="referral_code" name="referral_code"
                    placeholder="Enter referral code (e.g. LP001, REF20CODE)" autocomplete="off">
            </div>
        </div>
        <div>
            <button class="btn btn-primary" type="submit">Continue</button>
        </div>

        <hr class="my-3">
        <p class="small text-muted mb-1">Administrator?</p>
        <a href="{{ url('/admin') }}" class="btn btn-primary">Admin Login</a>

        <p class="form-footer-legal-text mt-3">
            By continuing you agree to our <a href="#">privacy policy</a> and <a href="#">terms of use</a>
        </p>
    </form>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // jQuery Validate for the login form
            $("#loginform").validate({
                rules: {
                    username: {
                        required: true,
                        minlength: 3 // Adjust min length based on your Retailer ID format
                    },
                    password: {
                        required: true,
                        minlength: 6 // Adjust min length based on your password policy
                    }
                },
                messages: {
                    username: {
                        required: "Please enter your email or Merchant ID.",
                        minlength: "Your input must be at least {0} characters long."
                    },
                    password: {
                        required: "Please enter your password.",
                        minlength: "Your password must be at least {0} characters long."
                    }
                },
                errorClass: "text-danger", // Class for error messages
                // No validClass and unhighlight as per Razorpay's minimalist error display
                highlight: function(element, errorClass) {
                    $(element).addClass(errorClass);
                },
                unhighlight: function(element, errorClass) {
                    $(element).removeClass(errorClass);
                },
                submitHandler: function(form) {
                    // Disable submit button
                    var submitBtn = $(form).find('button[type=submit]');
                    submitBtn.prop('disabled', true).html('Logging in...');

                    var formData = new FormData(form);
                    var refCode = $('#referral_code').val();
                    if (refCode) formData.set('referral_code', refCode);

                    // Make AJAX request
                    $.ajax({
                        type: 'POST',
                        url: "{{ url('/login') }}",
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 1) {
                                // Show success message
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    // Redirect to appropriate dashboard
                                    window.location.href = response.redirect;
                                });
                            } else {
                                // Show error message
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error'
                                });
                                submitBtn.prop('disabled', false).html('Continue');
                            }
                        },
                        error: function(xhr) {
                            var errorMessage = 'Login failed. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                title: 'Error!',
                                text: errorMessage,
                                icon: 'error'
                            });
                            submitBtn.prop('disabled', false).html('Continue');
                        }
                    });
                }
            });
        });
        $('#toggleReferralCode').on('click', function(e) {
            e.preventDefault();
            var wrap = $('#referralCodeWrap');
            var visible = wrap.is(':visible');
            wrap.slideToggle(200);
            $(this).attr('aria-expanded', !visible);
        });
        // If URL has ?ref=CODE, show referral field and pre-fill (e.g. /login?ref=REF20CODE)
        (function() {
            var params = new URLSearchParams(window.location.search);
            var ref = params.get('ref');
            if (ref && ref.trim()) {
                $('#referral_code').val(ref.trim());
                $('#referralCodeWrap').show();
                $('#toggleReferralCode').attr('aria-expanded', 'true');
            }
        })();
    </script>
@endsection