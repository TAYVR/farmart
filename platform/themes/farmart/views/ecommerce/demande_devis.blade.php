
<div class="container py-5">
    <h2>{{ __('Demande Devis') }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="post" action="">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('Name') }}</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('Message / Notes') }}</label>
            <textarea name="message" class="form-control" rows="4"></textarea>
        </div>

        <h4 class="mt-4">{{ __('Votre panier') }}</h4>
        <table class="table">
           
            <tbody>

            </tbody>
        </table>

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">{{ __('Envoyer la demande') }}</button>
        </div>
    </form>
</div>

