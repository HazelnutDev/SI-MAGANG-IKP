@extends('auth.layout')
@section('title', 'Lupa Password')

@section('auth')
    <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-4">
          <!-- Forgot Password -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="index.html" class="app-brand-link gap-2">
                  <span class="app-brand-logo demo">
                    <img src="{{ asset('logo/SI-MAGANG.png') }}" alt="SI Magang IKP Logo" style="width: 150px;height: 150px; border-radius: 50%; object-fit: cover;background-repeat: no-repeat;">
                  </span>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-2 text-center">Lupa Password? 🔒</h4>
              <p class="mb-4">Masukkan Email dan kami akan membantu Anda mengatur ulang password Anda</p>

              @if(session('success'))
                <div class="alert alert-success" role="alert">
                  {!! session('success') !!}
                </div>
              @endif
              @if($errors->any())
                <div class="alert alert-danger" role="alert">
                  {{ $errors->first() }}
                </div>
              @endif

              <form id="formAuthentication" class="mb-3" action="{{route('password.request')}}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    autofocus
                  />
                  @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                  @enderror
                </div>
                <button class="btn btn-primary d-grid w-100">Kirim Link Reset Password</button>
              </form>
              <div class="text-center">
                <a href="{{route('login')}}" class="d-flex align-items-center justify-content-center">
                  <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
                  Kembali ke Login
                </a>
              </div>
            </div>
          </div>
          <!-- /Forgot Password -->
        </div>
      </div>
    </div>

    <!-- / Content -->
@endsection