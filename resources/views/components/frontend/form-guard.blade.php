{{-- Anti-spam hidden fields. Field names must match App\Support\SpamGuard. --}}
{{-- Honeypot: hidden from humans; bots tend to fill every field. --}}
<div style="position:absolute; left:-9999px; top:-9999px; height:0; width:0; overflow:hidden;" aria-hidden="true">
    <label for="company_website">Company Website</label>
    <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
</div>
{{-- Time-trap: encrypted render time; server rejects if submitted too fast. --}}
<input type="hidden" name="form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
