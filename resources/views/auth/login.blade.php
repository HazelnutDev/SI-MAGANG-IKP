@extends('auth.layout')
@section('title', 'Login')

@section('auth')
    <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="{{route('login')}}" class="app-brand-link">
                  <span class="app-brand-logo demo">
                    <img src="{{ asset('logo/SI-MAGANG.png') }}" alt="SI Magang IKP Logo" style="width: 150px;height: 150px; border-radius: 50%; object-fit: cover;background-repeat: no-repeat;">
                  </span>
                  {{-- <span class="fw-bolder" style="font-size: 1.2rem">SI-MAGANG</span> --}}
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-2 text-center">Selamat Datang 🙌</h4>
              <p class="mb-3 text-center">Silahkan login untuk Kelola SI-Magang</p>

              @if($errors->has('login_error'))
              <div class="alert alert-danger">
                  {{ $errors->first('login_error') }}
              </div>
              @endif

              <form id="login" class="mb-3" action="{{route('login')}}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autofocus
                  />
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                  </div>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      class="form-control @error('password') is-invalid @enderror"
                      name="password"
                      placeholder="Masukkan Password"
                      aria-describedby="password"
                    />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember-me" />
                    <div class="d-flex justify-content-between align-items-center w-100">
                      <label class="form-check-label mb-0" for="remember-me"> Ingat Saya </label>
                      <a href="{{route('register')}}" class="ms-auto text-primary" style="font-size: 1rem;">
                        <span>Daftar Sekarang!</span>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
                </div>
              </form>

              <p class="text-center">
                <span>Lupa Kata Sandi?</span>
                <a href="{{route('password.request')}}">
                  <span>Klik Disini</span>
                </a>
              </p>
            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>

    <!-- / Content -->
@endsection