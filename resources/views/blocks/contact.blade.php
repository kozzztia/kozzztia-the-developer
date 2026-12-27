@php($static = config('site.static'))

<section class="contact" id="contact">
    <div class="contact__text">
        <h2>Є ідея? Напишіть</h2>
        <p>Розкажіть у двох словах, що потрібно зробити. Відповім на вашу пошту.</p>
    </div>

    <form class="contact__form" method="post" name="contact" data-contact
          @if ($static)
              action="/" data-netlify="true" netlify-honeypot="bot-field"
          @else
              action="{{ route('contact') }}"
          @endif>
        @if ($static)
            <input type="hidden" name="form-name" value="contact">
        @else
            @csrf
        @endif
        <p class="visually-hidden" aria-hidden="true"><label>Не заповнюйте <input name="bot-field" tabindex="-1" autocomplete="off"></label></p>

        <label class="field">
            <span>Ім’я</span>
            <input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required>
            @if (! $static) @error('name') <small class="field__error">{{ $message }}</small> @enderror @endif
        </label>
        <label class="field">
            <span>Пошта</span>
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="200" required>
            @if (! $static) @error('email') <small class="field__error">{{ $message }}</small> @enderror @endif
        </label>
        <label class="field field--wide">
            <span>Повідомлення</span>
            <textarea name="message" rows="5" maxlength="5000" required>{{ old('message') }}</textarea>
            @if (! $static) @error('message') <small class="field__error">{{ $message }}</small> @enderror @endif
        </label>

        <div class="contact__submit">
            <x-button>Відправити</x-button>
            <p class="contact__status" role="status" data-status>@if (! $static && session('sent')) Дякую! Повідомлення надіслано. @endif</p>
        </div>
    </form>
</section>
