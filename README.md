# Passgen

Passgen is a single-page PHP password generator. Open the page for **10 passwords of 16 characters each**, or choose a length and batch size and click **Generate Passwords**.

Every password includes an uppercase letter, a lowercase letter, a digit and a symbol. Passgen leaves out easily confused characters such as `B` and `8`.

## Options

| Setting | Default | What it does |
| --- | --- | --- |
| Password Length | 16 | Choose 6–32 characters per password. |
| Number of Passwords | 10 | Generate 1–1,000 passwords at a time. |
| Allow letter for first character | Off | By default, passwords start with a digit or symbol. Enable this to allow letters too. |
| Allow spaces in password | Off | Allow ordinary spaces between visible characters. Spaces are optional and never appear together or at either end. |

After each batch, the length and count fields return to 16 and 10. The checkboxes keep your selections. **Reset / Reload** restores all defaults and generates a fresh batch.

## Copying passwords

Use **Copy** beside a result or select the text and copy it yourself. Blue markers make spaces easier to spot. Both methods copy plain text and preserve each space as a single ASCII space (`U+0020`).

![Passgen with spaces enabled, showing three illustrative results, blue space markers and individual Copy buttons](public_html/passgen-preview.png)

*The screenshot shows three examples written for this preview. Never use them as passwords.*

## How generation works

PHP generates passwords on the server using `random_int()`. When spaces are enabled, a space has twice the weight of each visible character at interior positions. A space counts toward the length but cannot satisfy the symbol requirement. If a candidate fails any rule, Passgen discards it and draws a new one.

Passgen sends `Cache-Control: no-store` with the page and serves its fonts locally. The server handles every generated password, so use an instance you trust.

## Run locally

With PHP installed, run this command from the repository root.

```sh
php -S 127.0.0.1:8000 -t public_html
```

Open [http://127.0.0.1:8000/](http://127.0.0.1:8000/). For production, serve [`public_html/`](public_html/) over HTTPS with a PHP-capable web server. Passgen needs no database, Composer dependencies or build step.

## Credits and licensing

The original implementation was developed with help from ChatGPT and Phind. The background image was generated with DALL·E.

Passgen is released under the [Unlicense](LICENSE) and provided as is, without a commitment to ongoing support or maintenance.

The bundled fonts have their own SIL Open Font License notices for [Advent Pro](public_html/fonts/advent-pro-OFL.txt), [Fira Code](public_html/fonts/fira-code-OFL.txt) and [Gabarito](public_html/fonts/gabarito-OFL.txt).
