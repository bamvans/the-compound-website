# Booking, payments & member login: setup guide

The theme doesn't take payments itself. Card payments should always go through a proper payment provider, so the theme shows **plugins** in its own styled pages:

| Job | Plugin / service | Shown on |
|---|---|---|
| Member accounts, login, monthly memberships | **Paid Memberships Pro** (free core plugin) | *Member area* page and *Become a member* section |
| Classes, personal training, studio hire | **Amelia** (booking plugin) | *Book & join* page sections |
| Taking the money | **PayFast** or **Yoco** (South African payment providers) | Their secure payment page |

Until the plugins are set up, the **Book & join** page shows the enquiry form, and the **Member area** page shows a normal WordPress login. Nothing breaks if a plugin isn't installed yet.

> Plugin features and pricing change. Check each plugin's current plans before buying, especially which Amelia plan includes online payments through WooCommerce.

---

## 0. Before you start

- [ ] WordPress on a real host with **HTTPS/SSL**. Payment providers require it.
- [ ] The Compound theme installed and active.
- [ ] Business details for the payment account: company/ID documents and bank account.
- [ ] Pages the payment providers usually ask for: **Terms & conditions**, **Refund/cancellation policy**, **Privacy policy (POPIA)**, plus contact details on the site.

## 1. Payment account

Pick one, or both:

- **PayFast:** cards, Instant EFT, SnapScan and more; supports recurring billing. Sign up as a merchant and note the **Merchant ID**, **Merchant Key** and a **passphrase**. Use their **sandbox** to test first.
- **Yoco:** a good fit if the gym already uses a Yoco card machine. Enable online payments in the Yoco portal and get the **API keys**.

## 2. Memberships and login (Paid Memberships Pro)

1. **Plugins → Add New**, search *Paid Memberships Pro*, install and activate.
2. **Memberships → Settings → Payment Gateway**: choose **PayFast** (or your provider's add-on if it's listed), enter the keys, and start in **sandbox/test** mode.
3. **Memberships → Settings → Levels**: create the memberships, e.g. *Open gym*, *Unlimited classes*, *Fight team*, each with a **monthly recurring** price.
4. Let PMPro create its pages (Account, Levels, Checkout, Confirmation, Invoice).
5. Under **Settings → General**, tick **Anyone can register** if members should sign up themselves.

## 3. Bookings (Amelia)

1. Install **Amelia** (Plugins → Add New).
2. **Employees**: add the coaches.
3. **Services**: add *Personal training* (one per coach or type), with duration and price. Add *Studio hire* as a service with an hourly duration and price.
4. **Events** (or services with group capacity): add the weekly **classes** with capacity (e.g. 14 spots), make them recurring, and set the drop-in price.
5. **Payments**: connect Amelia to **WooCommerce** and install the **PayFast** or **Yoco WooCommerce gateway**, so Amelia bookings are paid through PayFast/Yoco. (This is the part that needs the right Amelia plan; check before buying.)
6. **Members book free**: use a member coupon, or Amelia packages, or *pay on arrival* for members. Pick whatever matches how the gym actually works.
7. Turn on Amelia's **email notifications** (booking confirmation and reminders) and the **customer panel**, so people can manage their bookings.

## 4. Connect it to the theme

1. **Pages → Add New**:
   - **Book**: template **Book & join** (Page attributes → Template).
   - **Member area**: template **Member area**.
2. **Appearance → Customize → The Compound → Booking, payments & login**:
   - **Book & join page** → *Book*
   - **Member area page** → *Member area*. This adds **Log in** to the header.
   - Paste the shortcodes from each plugin's settings or help screens, for example:
     - Classes: `[ameliaevents]` (or the catalog/booking shortcode for your class services)
     - Personal training: `[ameliabooking service=ID]`
     - Studio hire: `[ameliabooking service=ID]`
     - Memberships: `[pmpro_levels]`
     - Member area account: `[pmpro_account] [ameliacustomerpanel]`
   - Make sure **Demo mode** is **OFF**.
3. Every **Book now** button on the site now goes to the Book page, opened at the right section.

## 5. Test before going live

- [ ] Book a class, a PT session and studio hire with **sandbox/test** payments.
- [ ] Join a membership, then log in and out, and reset the password.
- [ ] Check confirmation emails arrive. Install **WP Mail SMTP** so they don't land in spam.
- [ ] Cancel a booking from the member area.
- [ ] Try it all on a phone.
- [ ] Switch PayFast/Yoco to **live** mode and do one real R5 to R10 test payment, then refund it.

## Demo mode (preview only)

*Customize → Booking, payments & login → Demo mode* shows a clickable sample booking flow with **sample prices**. It takes no payments and sends nothing. It exists only for the design preview. **Keep it off on the live site.**
