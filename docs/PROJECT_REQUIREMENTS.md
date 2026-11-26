# Project Requirements

## 1. Purpose and first-version boundary

The Donation Management System supports Al-Kalim Al-Tayyib Charity Organisation in receiving simulated donations, reviewing help applications, publishing privacy-safe fundraising campaigns, recording aid delivery, and reporting outcomes.

The first version must use Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, Bootstrap, Tailwind where already used, and vanilla JavaScript. It must be bilingual in Arabic and English, responsive, accessible, secure, and compatible with the existing interface. The primary currency is Sudanese Pound (SDG / ج.س).

Real payment processing, BigQuery, email notifications, and administrator specialization by category are not part of the first version.

## 2. Actors and permissions

### Visitor

- View the homepage, organisation information, categories, campaigns, completed campaigns, statistics, and campaign details without signing in.
- Donate as a guest through the simulated Sandbox Checkout.

### User

- Has all visitor capabilities.
- Donate and view an account donation history.
- Download receipts for account donations.
- Submit and manage a help application, provide requested information, upload additional documents, communicate with administrators within the application, and appeal a rejection.
- Have no more than one open help application at a time.

### Admin

- Review all help applications and their private documents in the first version.
- Request information, approve or reject applications, and manage the later campaign and aid-delivery workflow.
- Manage campaigns, categories, transactions, aid delivery, reports, users, internal notifications, and relevant settings.
- Search users, inspect activity, disable accounts, and reactivate accounts.
- Must not be created through public registration.

### Super admin

- Has all admin permissions.
- Exclusively creates and manages administrator accounts.
- Must not be created through public registration.

## 3. Required modules

### Public site and categories

- Public pages expose organisation information, statistics, categories, active campaigns, completed campaigns, and campaign details.
- Categories appear as cards; selecting a category displays campaign cards generated dynamically from database records.
- A campaign card displays its image, title, summary, target amount, raised amount, remaining amount, progress, status, details action, and donation action.
- Featured and urgent campaigns may appear on the homepage.
- Completed campaigns remain publicly visible for transparency.

### Approved public homepage correction

- Preserve the existing palette, typography, photographs, card styling, spacing, animations, responsiveness, and Arabic RTL/English LTR design. Use “Al-Kalim Al-Tayyib Donation Platform / جمعية الكلم الطيب الخيرية” consistently on the homepage and “Riyadh, Saudi Arabia / الرياض، المملكة العربية السعودية” as its public location.
- Replace fictional services with three truthful workflow cards: explore assistance campaigns, make a simulated donation, and follow progress and reviewed impact when published. Remove fictional figures, partners, public contact/social details, newsletter controls, unsupported hero claims, and placeholder/dead links. Keep authenticated users’ own account email private in their sidebar. Add no informational pages.
- Publish exactly three live metrics: lifetime platform-wide succeeded simulated donation amount; count of those succeeded donation rows once per donation; and completed Campaign count satisfying the current PublicCampaignQuery::visible() rules. Historical donations remain included even when campaigns become hidden, archived, expired, or categories/accounts are disabled. Public completed counts exclude hidden/deleted/unpublished/future-published records and preserve completed-campaign visibility after expiry.
- Use canonical positive SDG contribution strings and exact ReportMoney/BigDecimal arithmetic in chunks of 250, never floats or SQL monetary SUM. Empty results are 0.00 SDG and zero counts. Any malformed/noncanonical succeeded amount or currency makes the amount generically unavailable; the count remains independent. Do not silently omit corrupt contributions or expose integrity warnings.
- Query only required public scalar fields within a consistent read snapshot; operational MySQL/MariaDB uses next-transaction REPEATABLE READ, without session/timezone changes, row locks, business writes, or report audits. Do not call administrative reporting. Do not select identities, donor details, references, payment attempts/provider fields, application, delivery, proof, or note data. Escape metric values server-side outside HTML-bearing translation attributes. Do not cache homepage HTML or add public drilldowns.
- Display “Academic sandbox — no real money transfer occurred. / بيئة أكاديمية تجريبية — لم يحدث أي تحويل مالي حقيقي.” near statistics. These are simulated donation figures and public campaign status counts, not donor/beneficiary counts or real-world delivery outcomes. Do not describe the website as a graduation project. Coherent assistance completion remains administrative and is not a homepage metric.
- Category cards initially select the first eight active nondeleted categories with currently public campaigns, using slug, the localized name and the minimal ordering fields required for cursor pagination, and link to the existing localized campaign filter. With no eligible categories, offer the unfiltered campaign listing. Each category card displays its own stored uploaded image through the localized categories.image endpoint, resolved by slug for active nondeleted categories. Never assign photographs by position. Validate managed public-disk image bytes (JPEG including .jpeg, PNG, WebP; 5 MiB; 8000×8000), send detected Content-Type, nosniff and private no-store/no-cache headers on success and generic failures, and use a neutral existing-palette gradient and icon fallback on image-load failure. Images remain decorative with empty alt text, not evidence of category-specific outcomes. Preserve the minimal public projection with cursor ordering fields, existing card presentation, and separate campaign-image behavior.

### Approved active campaign directory

- The active mode of the public campaign directory lists only public, active campaigns eligible to accept donations under the shared donation rules. Category filtering is server-side, with nine campaigns per page in stable priority/publication/ID order and numbered pagination retaining the validated category filter.
- Completed campaigns remain accessible through existing direct public detail and published-impact visibility rules, but are excluded from the active directory. No visit or beneficiary counters, database-schema changes, or operational data writes are required.

### Approved completed campaigns and public impact reports

- The directory supports allowlisted active/completed modes with server-side category filtering and nine campaigns per page. Completed mode requires existing public visibility, completed status and a nonfuture completion timestamp; order by completion descending, then ID descending. Completed cards never accept donations. Impact links require public bilingual impact publication; otherwise show report-in-preparation text. Existing direct completed details remain accessible under the existing visibility rules, with truthful unavailable states for missing timestamps.
- Completed details use existing lifecycle dates, successful-donation count/latest time, and at most three eligible active suggestions, preferring the same category. Financial figures are reconciled against succeeded SDG donations using exact arithmetic; inconsistent values are withheld. Private identities, payments, documents, notes, proofs and private delivery records are never exposed.
- Dedicated localized public impact reports require public completion and a nonfuture impact-publication timestamp after completion, with both localized narratives available. Delivery aggregates are omitted because the existing validator is part of private reporting. Canonical-URL sharing and browser print/save support reports without a server-side PDF dependency. Reports are stateless private/no-store reads, with no audit writes, cookies, operational writes, tracking, visit or beneficiary-count/type/location fields, or schema changes.

- The public impact report is a formal bilingual document with localized breadcrumbs, the configured textual brand, an authoritative impact-publication date, a completion thank-you, the published narrative, and horizontal campaign, timeline/donation, and financial tables. Use only the existing privacy-safe authoritative aggregates. Bottom actions share the canonical URL with an invisible copy fallback and use browser print/save; no visible URL input or server PDF is required.

### Approved desktop homepage carousels

- Initially cursor-paginate eight eligible public categories and twenty eligible public campaigns using minimal public projections plus required ordering fields and eager loading. Fetch subsequent batches of eight categories or twenty campaigns through localized guest GET home.categories.batch and home.campaigns.batch endpoints, accepting only an encrypted authenticated cursor bound to its locale and kind. Return shared Blade card HTML, next_cursor and has_more; apply 30 requests/minute/IP throttling, no-store/private, no-cache and nosniff headers, and generic failures. No category-creation maximum, super-admin approval or notification workflow is introduced. Preserve category ordering by display_order, name_en, id and campaign ordering by priority descending, published_at descending, id.
- On desktop (1200px and wider), show categories in groups of eight (four columns and two rows), advancing by eight; show four campaigns in one row, or five at 1800px and wider, advancing by one. Disable previous/next at endpoints; hide controls without reserved space when navigation is unnecessary. Campaigns have a position/progress indicator and retain view-all navigation. No campaign-card autoplay or looping.
- Order the homepage as separate white navigation, compact hero (360–480px desktop height), localized platform-message strip, campaign cards and view-all action, completed-campaign/published-impact banner, categories, existing statistics, existing platform steps, and footer. Preserve current hero assets/copy and authentic public queries, exact financial values, secure images and encrypted batching. Hero autoplay uses explicit play/pause controls, pauses after interaction and while hidden, and is disabled for reduced-motion users. The impact banner uses the existing completed directory and an identity-colored gradient; add no fictional services, records, images or counts. Desktop visual review covers 1920×1080 and 1366×768; mobile visual review remains deferred.
- Use local vanilla JavaScript, accessible bilingual buttons, visible focus, live position announcements and logical RTL/LTR placement. Without JavaScript the initial eight categories and twenty campaigns remain visible, with the all-campaigns navigation available. Categories fetch only when the next group is requested; campaigns fetch when the next four-card window reaches the loaded boundary. Retain loaded cards, deduplicate by slug, serialize requests, allow retry without hiding current cards, and stop fetching when next_cursor is null. Progress describes the loaded range, with + while more batches exist. Cursor pagination is a live traversal, not a frozen snapshot: edits to ordering fields between requests can move records across the cursor boundary; deduplication prevents repeated cards, but previously loaded content is not revalidated. Preserve category slug images and neutral fallback, campaign image/visibility/privacy/money rules, existing styling and mobile layouts. Mobile redesign and visual review remain deferred. Add no carousel dependency or external asset.

### Donations and Sandbox Checkout

- The public donation-entry page uses adjacent campaign-details (approximately 60%) and donation-form (approximately 40%) cards, with details first in English LTR and on the right in Arabic RTL, stacking on narrower screens. Preserve the navy, orange and light-blue identity, campaign image endpoint, escaped localized public content, exact decimal SDG totals and progress, and private response headers. Show only successful-donation count and latest successful paid_at relative time through scalar aggregates, with a localized no-donations state; expose no donor, applicant, delivery or payment data.
- Show two stages (Donation details active, Payment inactive), preset amounts 10/15/20 SDG and a custom amount using the same validated amount field, an authenticated anonymous checkbox retaining canonical backend values, and an orange Continue to payment action. Remove the large academic/sandbox warning from this entry page without replacing it with another simulation notice. Checkout and receipt disclosures, sandbox-only safeguards, guest support, authorization, CSRF, idempotency and server-side eligibility/remaining-amount validation remain unchanged.

- Allow both guest and registered donations without requiring guests to register.
- Collect only the minimum guest information needed for a receipt.
- Let donors display a public name, first name only, or remain anonymous.
- The current Sandbox Checkout Donation statuses are `pending`, `succeeded`, `failed`, `cancelled`, and `expired`. Only `succeeded` Donations fund campaigns. Refunds remain a later increment.
- Assign every transaction a unique reference and provide a receipt that clearly states it is a sandbox simulation and no real money was processed.
- Give registered donors a donation history and downloadable receipts.
- Simulated administrator refunds are deferred; they are not part of the current checkout or aid-delivery increment.

### Help applications

- Allow a signed-in user to create and save a draft application.
- Capture the applicant's full name, email, phone, address, date of birth, identity or passport information, requested amount, private story, preferred general receiving method, data-processing consent, and preferred public identity presentation. Exact validation and encryption are implemented in later scoped increments.
- Do not ask the applicant to select, submit, or control a category. An authorized administrator assigns an appropriate active category after reviewing the private application and supporting documents; client-supplied category identifiers must never control that assignment.
- Treat `preferred_receiving_method` as free text describing a general preference, such as bank transfer, cash, electronic wallet or card, a trusted person's account, or another suitable method. The user-facing label is "Preferred way to receive assistance / الطريقة المفضلة لاستلام المساعدة".
- Do not collect a bank name, account number, card number, wallet identifier, trusted-person account details, or any other actual transfer destination at application time. The preference is not a final transfer instruction.
- Allow a draft to be saved temporarily without documents, but require at least one supporting document before submission for review. An application may contain multiple supporting documents, such as medical reports and operation estimates, tuition invoices and admission letters, or other evidence appropriate to the need.
- Keep supporting documents private and visible only to the applicant owner and authorized administrators. Documents never become public campaign files automatically.
- Permit administrators to request missing information or additional documents. Move the application to `additional_information_required`, notify the applicant internally, and allow a private response and requested-document upload within the application. After the applicant responds, return the application to `under_review` and notify administrators internally.
- After rejection, require the applicant to choose either to appeal the rejected application or to close it and submit a new application. The applicant cannot have an open appeal and a new open application at the same time, and opening a new application permanently ends the option to appeal the previous rejected application.
- Detect possible duplicate or previous applications using verified identity information such as identity or passport number. Show reviewing administrators a warning and, when authorized, links to related applications; never reject automatically and require a documented administrator decision.
- Keep application messages, information requests, responses, and files private.
- Never expose the applicant's identity, contact details, private story, supporting documents, messages, receiving preference, synthetic receiving instructions, internal notes, or decision and appeal text publicly.

#### Applicant submission requirements

- An applicant may submit a Help Application only when the actor is an authenticated, active ordinary user with no required password change pending; the actor owns the application; the application is `draft`; `open_slot` is exactly true; `category_id` remains null; all required applicant information is complete and valid; complete identity information and a consistent current blind index and version exist; explicit consent is accepted; and at least one active, eligible supporting document is present with verified private managed bytes. Applicant-controlled Category input is prohibited.
- The following fields may be incomplete or null in a draft but are required and valid at submission: `full_name`, `email`, `phone`, `address`, `date_of_birth`, `identity_document_type`, `identity_issuing_country`, `identity_document_number`, `identity_blind_index`, `identity_blind_index_version`, `requested_amount`, `private_story`, `preferred_receiving_method`, and `public_identity_preference`. Retain the approved length, enum, date, exact-money, normalization, encryption, privacy, and identity rules. Do not invent a minimum applicant age, new phone syntax, an ISO country registry beyond the approved two-letter issuing-country format, or semantic regular-expression detection for bank, card, wallet, or account identifiers inside the free-text receiving preference.
- Submission changes exactly: `status` moves from `draft` to `pending`; `open_slot` remains true; `category_id` remains null; `submitted_at` is set to the transition time; `status_changed_at` is set to that same transition time; `updated_by` is set to the locked applicant; and the server records the approved consent version and consent time. Submission must not set review, decision, Category-assignment, Campaign, aid-delivery, or public-content state.
- The approved consent version is `help_application_v1`. Changing the approved text requires a new consent version.
- The exact approved English consent text is: “I confirm that the information I provided is accurate to the best of my knowledge. I consent to the Al-Kalimah Foundation securely storing and processing my private personal information, identity information, story, and supporting documents solely to review and manage my request for assistance. I understand that submitting the application locks the current draft, does not guarantee approval, and does not automatically publish my story, identity, or documents.”
- The exact approved Arabic consent text is: “أؤكد أن المعلومات التي قدمتها صحيحة حسب علمي، وأوافق على قيام مؤسسة الكلمة بحفظ ومعالجة بياناتي الشخصية الخاصة ومعلومات هويتي وقصتي ومستنداتي الداعمة بصورة آمنة، وذلك فقط لمراجعة طلب المساعدة وإدارته. وأفهم أن إرسال الطلب يؤدي إلى قفل المسودة الحالية، ولا يضمن قبول الطلب، ولا ينشر قصتي أو هويتي أو مستنداتي تلقائيًا.”
- Display the complete bilingual consent text immediately beside an unchecked consent control. Consent requires a deliberate affirmative action, is never inferred from saving a draft, and has a server-controlled version and timestamp. Consent text, version, and time are private compliance state and must not appear in public content or audit values.
- At least one submission document must belong to the locked Help Application; have `removed_at` set to null; have a controlled, non-null purpose; have a security status allowed by validated submission-eligibility configuration; have a canonical private path owned by the application and document; exist on the dedicated private disk; and match the stored byte size and SHA-256 digest when streamed. Missing, malformed, or unsafe eligibility configuration fails closed.
- The submission service locks the application before eligible document rows, preserving the existing document-mutation lock order, and inspects eligible candidates until at least one complete metadata-and-byte match is established. It never restores a removed document and never reads a foreign, traversal, public, malformed, or unmanaged path. Document metadata and parser or storage diagnostics must not appear in errors, logs, audits, sessions, URLs, notifications, or public content. Storage presence cannot be perfectly atomic against infrastructure loss, but applicant upload and removal races must serialize through the locked application.
- At submission, recompute the identity blind index and version from the locked encrypted identity values and compare the digest in constant time. Compare possible previous applications through keyed blind indexes without decrypting unrelated applications. A possible match never automatically rejects or approves an application.
- Create durable private administrator-review warning records for matching prior applications. A warning may contain only the internal application IDs or references required for authorized review, and duplicate rows for the same application and match pair are prohibited. Warnings and matching identifiers must never appear publicly or in general audit values, logs, applicant responses, sessions, URLs, or notifications. Administrator warning review and resolution UI belongs to a later bounded workflow.
- The first valid locked submission creates exactly one pending transition, one audit entry, one duplicate check, and the required internal notifications. A repeated or concurrent request after successful submission is a harmless idempotent no-op that redirects to the private application status or index page with a generic already-submitted message. It must not change timestamps or create another audit, duplicate-warning record, or notification, and it must not reveal private state to a non-owner.
- The submission audit action is exactly `help_application.submitted`. Its exact allowed old values are `status = draft` and `open_slot = true`; its exact allowed new values are `status = pending` and `open_slot = true`. Never include applicant or identity fields, blind indexes, consent text/version/time, Category, story, amount, receiving preference, document IDs/counts/purposes/statuses/metadata/paths/checksums, duplicate matches, notification recipients or payloads, request data, or transition timestamps. Audit failure before commit rolls back submission.
- On the first successful submission, notify the applicant internally that the private application is pending review and notify eligible active administrators that a new private Help Application requires review. Internal notification payloads contain only minimal privacy-safe routing and state information and exclude identity data, story, requested amount, receiving preference, document metadata, Category assumptions, and transfer details. Notification recipients exclude inactive or otherwise ineligible accounts.
- Internal notifications are database-backed and are not dispatched before the submission transaction commits. Notification failure after commit must not roll back or corrupt the submission, and repeated or concurrent submission must not create duplicate notifications. Notification storage, recipient rules, private routes and UI, read state, and after-commit behavior must exist before submission integrates notifications. No mail notification or queued email is sent in this version.
- After submission, the applicant cannot edit draft fields, upload documents, or remove documents. The private application index displays the pending state, while edit, upload, removal, and submit controls are absent. Private values and documents remain private, and submission creates no Campaign or public story automatically.

#### Supporting-document policy

- Accept exactly PDF, JPEG, and PNG supporting documents in the first version. Store JPEG files with the canonical `.jpg` extension; do not accept SVG, WebP, HEIC, GIF, or other image formats.
- Limit each file to 10 MiB, each Help Application to 10 active documents, and the combined size of its active documents to 50 MiB.
- Use only server-generated, application-owned paths on a dedicated private disk outside the public web root. Never create a public URL or symbolic link, use an original filename as a storage path, or expose a storage path.
- Resolve documents through non-sequential references, but never treat knowledge of a reference as authorization. Validate the application, document, and path ownership before every filesystem operation.
- Encrypt original display filenames. Authorized private interfaces may display a decrypted original filename, but downloads use a generic generated filename and are attachments by default.
- Immediately before or directly beside the download control for an `accepted_unscanned` document, display this conspicuous bilingual warning: "Security notice: This document passed structural validation but has not been scanned for malware. Download and open it only on a protected, fully updated device. / تنبيه أمني: اجتاز هذا المستند التحقق البنيوي، لكنه لم يُفحص من البرمجيات الخبيثة. قم بتنزيله وفتحه فقط على جهاز محمي ومحدّث بالكامل." Download must require deliberate user action and must never start automatically. The interface must never describe the document as safe, verified clean, virus-free, or malware-free; PDFs remain attachment-only and must not open automatically or render inline.
- Keep uploads immutable. Replacement creates a new document and removes the old one through an authorized operation. Applicants may remove documents only while the application is `draft`; removal after submission is reserved for a future authorized administrator workflow with a documented reason.
- Commit logical removal before best-effort post-commit deletion of managed bytes, preserve tombstone metadata for application history, and never read or delete a foreign, traversal, public, or unmanaged path. Leftover bytes do not restore a removed document.
- Use controlled purposes containing exactly `medical_report`, `cost_estimate`, `tuition_invoice`, `admission_letter`, and `other`. Purpose may be unset in a draft but must be selected before the document is eligible for submission.
- Represent future document security state with at least `pending`, `accepted_unscanned`, `clean`, and `rejected`. The first version has no antivirus or malware scanner; a structurally validated document accepted under this limitation is `accepted_unscanned`, never `clean` or described as malware-safe.
- Under the approved first-version policy, an active, present, fully validated `accepted_unscanned` document with a selected purpose may satisfy the minimum supporting-document requirement. This policy must remain replaceable when malware scanning is introduced.
- A future scanner may move `pending` or `accepted_unscanned` to `clean` after a successful scan or to `rejected` after a failed scan. Historical `accepted_unscanned` documents must never be silently reinterpreted as `clean`.

### Application review and campaign creation

- Let administrators view all applications and private supporting documents in the first version.
- Let administrators request more information, approve an application, or reject it with a reason.
- After approval, require an administrator to prepare separate, approved, privacy-safe public campaign content and choose the category, image, target amount, priority, featured state, and whether the campaign remains `draft` or is published as `active`. The applicant's private story is not the campaign's public story.
- Publishing changes the campaign to `active`, records `published_at`, and creates the public campaign card in the selected category.
- Preserve a private link between the campaign and its source application.

### Campaign management

- Support campaign creation and management without a mandatory expiry date.
- Allow administrators to pause or cancel a campaign only with a documented reason.
- Automatically mark a campaign funded when its target is reached.
- Stop accepting donations once a campaign is fully funded.
- Retain completed campaigns publicly and allow a privacy-safe impact update after aid delivery.

### Aid delivery

- This increment is entirely academic and synthetic: request synthetic receiving instructions only after full campaign funding, store details encrypted, and retain the existing private plaintext delivery-method enum. Never collect real financial credentials, transfer evidence, or identity documents through coordination or delivery.
- Only an eligible assigned reviewer or eligible super-admin administers delivery after confirmed coordination. The owning applicant may read their private status, amount, transitions, and system-generated sandbox proof; other administrators and the public have no access.
- The first explicit start atomically changes Campaign from `funded` to `aid_delivery` and HelpApplication from `campaign_active` to `aid_delivery`, preserving the open application slot and existing funding/publication fields. Later delivery actions never rewrite the first delivery-start time.
- Multiple positive SDG instalments are permitted, with exactly one unfinished instalment at most per coordination. States are `in_progress → simulated_delivered` (terminal) or `in_progress → problem → in_progress`. A problem requires an encrypted private explanation of 1–2000 UTF-8 characters; other transitions accept no notes.
- Funding authority is the exact sum of `succeeded` Donations, reconciled against Campaign.raised_amount and the fully funded target. Delivered instalments alone reduce the undelivered assistance balance. Transactions and safe replay protection prevent duplicate financial effects.
- Proof is an immutable private system-generated database record with opaque sandbox references and generator/version metadata. It is not an uploaded file, PDF, bank receipt, or claim of a real transfer. Amounts are resolved from the delivery, and method/details are never duplicated into delivery, proof, audit, or notification records.
- Confirmed coordination is read-only and remains privately readable during aid delivery and historical states, including after category/content inactivity. New delivery mutations require fresh full coherence and eligible participants. Audit values contain status/state only; outbox notifications contain delivery UUID and canonical action only.
- Every delivery/proof page states: “Academic sandbox — no real financial transaction or aid transfer occurred.”
- The original delivery-ledger increment excluded refunds, real transfers, external providers, uploads, applicant acknowledgements/disputes, cancellation shortcuts, completion, and public impact publishing. Subsequent approved increments implement private completion and optional immutable public impact publication as specified below; remaining exclusions and existing expiry behavior are unchanged.

### User, category, notification, audit, and settings administration

- Let administrators list and search users, view activity, disable accounts, and reactivate accounts.
- Reserve administrator-account management for super administrators.
- Store Arabic and English category names and descriptions, icon, image, display order, active or hidden state, soft-deletion state, and restoration state.
- Prevent permanent deletion of a category that has campaigns unless those campaigns are handled safely.
- Provide internal notifications for new application submission, submission confirmation, review started, information or additional-document requests, applicant responses or document uploads, approval or rejection, appeals, campaign conversion or activation, campaign funding, requests for synthetic receiving instructions, aid delivery, and completion, as well as relevant donation events.
- Audit important user and administrator actions.
- Provide settings for organisation identity, logo, contact details, currency, minimum donation, upload limits, and whether help applications are open.

## 4. Workflows

### Donation workflow

1. A visitor or registered user selects an eligible campaign and donation amount.
2. If the requested amount exceeds the remaining target, the system offers only the remaining required amount.
3. The donor provides the required receipt information and chooses their public identity display.
4. Sandbox Checkout records one idempotent transaction with a unique reference and a simulated outcome.
5. Only a `succeeded` Donation increases the campaign total. Duplicate submission must not create a second financial effect.
6. Reaching the target changes the campaign to funded and closes it to further donations.
7. Before aid delivery begins, a simulated refund (deferred) reverses the `succeeded` contribution correctly within a database transaction and returns a `funded` campaign to `active` if its raised amount falls below the target. After aid delivery begins, ordinary refunds are prohibited and any exceptional correction is processed as a separately audited administrative adjustment.

### Applicant and beneficiary workflow

1. A signed-in user starts or resumes a draft while having no other open application.
2. The applicant supplies personal and identity details, a private story, requested amount, preferred general receiving method, consent, and public-identity choice. The applicant does not choose or submit a category and does not provide actual transfer details.
3. The applicant uploads one or more private supporting documents and submits the application. A draft may temporarily have no documents, but submission requires at least one active, present, fully validated document with a selected purpose that is eligible under the approved document-security policy. In the first version, this may be an `accepted_unscanned` document and must never be represented as `clean`. The system checks verified identity information for possible duplicate or previous applications and flags possible matches for administrative review.
4. An administrator reviews the private story and documents, assigns an appropriate active category, and considers any duplicate warning and authorized links to related applications. The administrator may request information, approve the application, or reject it with a documented reason; a duplicate warning never determines the decision automatically.
5. If information or documents are requested, the application moves to `additional_information_required`. The applicant receives an internal notification and responds privately within the application, including uploading requested documents; the application then returns to `under_review`, and administrators receive an internal notification.
6. After rejection, the applicant chooses either to appeal the rejected application or to close it and submit a new application. An open appeal and a new open application cannot coexist, and opening the new application makes the previous rejection ineligible for appeal.
7. An approved application may be converted into a privately linked campaign. An administrator prepares separate privacy-safe public content using the administrator-assigned category, and the campaign may then be published.

### Campaign and delivery workflow

1. An administrator prepares a draft campaign from an approved application.
2. Publishing sets the campaign status to `active`, stores the publication time separately in `published_at`, exposes its database-generated card, and accepts donations until paused, cancelled, or fully funded.
3. Funding completion changes its status automatically.
4. Only after the campaign is 100% funded, an administrator requests synthetic receiving instructions from the beneficiary within the private system. The encrypted details may differ from the earlier general preference and remain excluded from public content and audit payloads.
5. An eligible administrator records one or more private, auditable simulated aid deliveries after confirmed coordination.
6. After exact reconciliation of fully simulated delivered aid, an eligible assigned reviewer or super-admin privately completes the Campaign and Help Application together. Completion releases the application's open slot by setting `open_slot` to null.
7. An eligible campaign-publication administrator may later draft and optionally publish separate, synthetic, privacy-safe bilingual impact text. Published impact is immutable in this increment. Private delivery data never becomes public.

## 5. Status lifecycles

### Application statuses

`draft` → `pending` → `under_review`

The canonical help application statuses are `draft`, `pending`, `under_review`, `additional_information_required`, `approved`, `rejected`, `appealed`, `converted_to_campaign`, `campaign_active`, `aid_delivery`, `completed`, and `closed`.

From `under_review`, an application may move to `additional_information_required`, `approved`, or `rejected`. Requested information returns the application to `under_review`. After `rejected`, the applicant may move the application to `appealed`, or move it to `closed` and create a new application, but not both. An open appeal and a new open application cannot coexist. Once a new application is opened, the previous rejected application cannot move to `appealed`. An approved application may progress through `converted_to_campaign`, `campaign_active`, `aid_delivery`, and `completed`.

Transitions must be authorized and auditable. Closing a rejected application makes the applicant eligible to create a new application.

### Campaign statuses

The canonical campaign statuses are `draft`, `active`, `paused`, `funded`, `aid_delivery`, `completed`, and `cancelled`.

- Publishing moves a campaign from `draft` to `active`; publication is represented by the `active` status and its time is stored separately in `published_at`.
- An authorized administrator may pause or cancel with a documented reason.
- Reaching the target automatically moves an active campaign to funded.
- Before aid delivery begins, if a refund reduces the raised amount below the target, the campaign automatically moves from `funded` back to `active`.
- Delivery activity moves a funded campaign into `aid_delivery`.
- Private completion requires exact reconciliation of succeeded funding, the Campaign target and raised totals, and terminal simulated deliveries with proofs. Public impact publication is separate and optional.

### Transaction statuses

The current canonical Sandbox Donation statuses are `pending`, `succeeded`, `failed`, `cancelled`, and `expired`. Only `succeeded` Donations count toward raised totals. The following refund rules are deferred to a later increment. Before aid delivery begins, refunds must correctly reverse the applicable contribution and return a `funded` campaign to `active` automatically if its raised amount falls below the target. After aid delivery begins, ordinary simulated refunds are prohibited; any exceptional financial correction must be a separately audited administrative adjustment that preserves the rule that delivered aid never exceeds valid raised funds.

## 6. Business rules

- Use MySQL/MariaDB as the operational database and SDG / ج.س as the primary currency.
- Public campaign content must be prepared separately by an administrator and remain privacy-safe. The applicant's private story is not the campaign's public story, and identity, contact details, documents, messages, receiving preference, synthetic receiving instructions, internal notes, and decision or appeal text must never appear publicly.
- Applicants do not select or submit categories. An authorized administrator assigns an active category after reviewing the private application and documents, and client-supplied category identifiers must never control assignment.
- Draft applications may temporarily have no supporting documents, but submission requires at least one active, present, fully validated document with a selected purpose that is eligible under the approved security policy. Multiple documents are permitted; all remain private and never become campaign files automatically.
- The first version explicitly accepts structurally validated supporting documents without antivirus or malware scanning and records them as `accepted_unscanned`, never `clean`. This limitation must remain visible and replaceable by future scanning.
- At application time, collect only a general free-text receiving preference, not bank, account, card, wallet, trusted-person account, or other transfer-destination details. Request and encrypt synthetic receiving instructions only after the associated campaign is fully funded.
- A user can have only one open application at a time. An open appeal and a new open application cannot coexist, and opening a new application ends eligibility to appeal the previous rejected application.
- On submission, compare verified identity information such as identity or passport number to detect possible duplicate or previous applications. A match creates an administrator-visible warning and authorized links to related applications, but never an automatic rejection; the administrator must document the decision.
- Campaigns do not require an expiry date.
- A published campaign has status `active`, with its publication time stored separately in `published_at`.
- Completed campaigns remain publicly visible after any earlier campaign expiry; unpublished impact drafts remain private.
- Campaign totals currently derive only from `succeeded` Donations; valid refund adjustments are deferred.
- Each transaction reference is unique; payment and refund actions are idempotent.
- Before aid delivery begins, a refund that reduces a funded campaign below its target automatically returns it from `funded` to `active`.
- After aid delivery begins, ordinary simulated refunds are prohibited. Exceptional financial corrections require separately audited administrative adjustments, and delivered aid must never exceed valid raised funds.
- A fully funded campaign accepts no further donations.
- A donation above the outstanding target is reduced by offering only the remaining amount.
- Aid may be delivered in one or multiple instalments, while raised, delivered, and remaining totals remain consistent.
- Category deletion must preserve or safely handle associated campaigns.
- Email is not required; first-version notifications are internal.

## 7. Security and quality requirements

- Enforce role-based authorization with middleware, Policies, and server-side checks.
- Use Form Request validation and retain CSRF protection and secure password hashing.
- Restrict Help Application documents to their applicant owner and authorized administrators. Store them only on a dedicated private disk outside the public web root, without a public URL or symbolic link, and keep them completely separate from Campaign files and public content.
- Use non-sequential document references without treating them as authorization. Validate application/document ownership and strict server-generated managed-path ownership before every filesystem operation, and never expose storage paths.
- Detect MIME type server-side and require exact extension-to-detected-MIME agreement. Do not trust browser-supplied MIME types or filename extensions. Reject malformed, truncated, mismatched, polyglot, or unsupported files wherever detectable.
- Accept supporting documents only as PDF, JPEG stored canonically as `.jpg`, or PNG, subject to a 10 MiB per-file limit, 10 active documents per application, and 50 MiB combined active size.
- For JPEG and PNG, require successful decoding, positive dimensions, maximum width and height of 8,000 pixels, and no more than 40,000,000 total decoded pixels. Reject malformed images and decompression-bomb candidates.
- For PDF, require `.pdf`, server-detected `application/pdf`, a valid PDF signature, and successful structural parsing by an approved parser. Limit documents to 100 pages and reject malformed, encrypted, or password-protected PDFs, embedded files, JavaScript or actions, launch actions, active forms, and other detectable active content. If the required structural safety conditions cannot be established, fail closed. Structural validation does not replace malware scanning.
- The first version has no antivirus or malware scanner. Record a document that passes all available validation as `accepted_unscanned`; never call or mark it malware-safe or `clean`. Reserve `clean` for a future successful malware scan.
- Encrypt original filenames and never use them as storage paths. Authorized private interfaces may display them, but downloads use generic generated filenames, default to attachment delivery, do not render arbitrary PDFs inline, and apply private `no-store` caching, `nosniff`, and restrictive response headers.
- Before an authorized user deliberately downloads an `accepted_unscanned` document, place this conspicuous warning immediately before or directly beside the download control: "Security notice: This document passed structural validation but has not been scanned for malware. Download and open it only on a protected, fully updated device. / تنبيه أمني: اجتاز هذا المستند التحقق البنيوي، لكنه لم يُفحص من البرمجيات الخبيثة. قم بتنزيله وفتحه فقط على جهاز محمي ومحدّث بالكامل." Never start the download automatically or describe the file as safe, verified clean, virus-free, or malware-free. Authorization, application/document ownership checks, dedicated private storage, generic download filenames, private `no-store` caching, `nosniff`, and restrictive response headers remain mandatory; first-version PDFs remain attachment-only and must neither open automatically nor render inline.
- Never place document bytes, original filenames, paths, hashes, MIME details, purpose, size, or request payloads in audit values.
- Treat document uploads as immutable. Commit logical removal first, delete only validated managed bytes after commit using best-effort cleanup, preserve tombstone metadata, and never restore removal merely because leftover bytes remain.
- Store synthetic receiving instructions encrypted and restrict them to the private aid-delivery workflow after campaign funding. Never place them in public content or audit payloads; when an authorized interface displays an identifier, show only a masked form.
- Never store full card numbers, CVV, or real payment details.
- Rate-limit sensitive actions.
- Use database transactions for financial state changes and idempotency controls for sandbox payments and refunds.
- Audit important user and administrator actions.
- Use soft deletion wherever recovery is required.
- Provide automated feature tests for critical workflows, including authorization, financial state changes, private documents, and lifecycle rules.
- Provide seeded demonstration accounts and data for the final presentation without exposing secrets.
- Back up the operational MySQL/MariaDB database, privately stored beneficiary documents, uploaded campaign images, and other required storage files regularly through a defined, recoverable process. Protect backup files from public access, and document the recovery procedure so it can be tested.
- Keep forms accessible and the interface responsive and bilingual.
- Develop incrementally, make focused changes, and avoid unrelated refactoring.

## 8. Reports

### Approved private reporting increment

- Implement one screen-only administrative report at `GET /admin/reports`. CSV and PDF exports are deferred until after the final review/design phase, but must be delivered before final project delivery. No chart library or broad administration redesign belongs to this increment.
- Active `admin` and `super_admin` accounts without a required password change may use the separate `viewReports` ability regardless of reviewer assignment. This grants global delivery aggregates only; individual coordination and delivery permissions remain unchanged.
- Use UTC calendar dates. Default to today and the preceding 29 days. Require both custom dates, reject invalid/reversed/future dates, and limit the inclusive range to 366 days. Use half-open boundaries from start midnight through midnight after the end date. Group only by day or month, with zero-filled buckets. Today's figures are partial.
- Strictly allow only `start_date`, `end_date`, `group_by`, `campaign_page`, and `category_page`. Fix both table page sizes at 25, bound page numbers to 1–10,000, and preserve only validated parameters in links. Reject extra parameters and request bodies without flashing input.
- Display lifetime succeeded donation amount/count; selected-period succeeded amount/count and daily/monthly buckets using `paid_at`, never creation time; and period funding by currently active nondeleted category, including zero-total categories and a separate inactive/deleted-category subtotal. Categories describe current assignment, not donation-time history.
- Preserve historical succeeded donations irrespective of guest/anonymity, disabled related accounts, campaign expiry/status/deletion, or category visibility. Donation status is the contribution authority; payment attempts are never counted as contributions. Refund reporting remains deferred.
- Display current counts for all five Donation statuses, all seven Campaign statuses (`draft`, `active`, `paused`, `funded`, `aid_delivery`, `completed`, `cancelled`), and all twelve Help Application statuses. These are current distributions, not historical status reconstructions. Exclude soft-deleted campaigns from operational counts and display their archived count separately. Unknown raw statuses appear only as an unrecognized-status count.
- Reuse Campaign status counts as the current outcome summary; do not invent success/failure rates. Count active nondeleted campaigns with `expires_at` at or before generation as “Active campaigns past expiry,” a subset of active campaigns. Expiry never reclassifies a completed campaign.
- Show paginated lifetime funding reconciliation for every Campaign, including archived records: successful donation ledger amount, stored raised amount, target amount, and signed stored-minus-ledger difference. Never trust the stored total without reconciliation or repair records during reporting.
- Show global lifetime validated terminal simulated-delivery amount/count and undelivered raised balance (lifetime succeeded funding minus validated delivered amount). This is not a bank balance and includes campaigns not yet ready for delivery. Do not substitute fundraising target shortfall for this balance. Show coherent linked completed Campaign/Application counts independently of optional public impact publication.
- Check delivery linkage, terminal state, canonical SDG money, ordered transition revisions/timestamps, sequential instalments, matching proof existence/time, parent state, and funding. Proof contents, references, methods, notes, and private details never reach the report. Completed assistance additionally requires consistent parent completion times, released open slot, and exact ledger/target/stored/delivered agreement. Identify first/subsequent instalments by observed delivery ID ordering per campaign (uniquely linked to coordination), including rejected entries and across chunks, rather than by validated delivery count. An invalid earlier entry withholds the aggregate but must not manufacture a first-entry warning for a later valid entry.
- Use live queries in one consistent read transaction without row locks or summary tables. On operational MySQL/MariaDB use per-transaction REPEATABLE READ; reject nesting that cannot establish that snapshot. Never change or restore the connection session timezone: preserve the established timestamp read/write convention for mixed TIMESTAMP lifecycle fields and DATETIME delivery fields. UTC-labelled calendar filters retain the established application/database convention without fixed offsets or timestamp reinterpretation. Read monetary values in bounded chunks and use exact `Brick\Math\BigDecimal` string arithmetic, never SQL monetary SUM or PHP floats/native money casts. Stored-money validation permits zero; contribution validation requires positive SDG money.
- Invalid money/currency makes affected amounts unavailable. Missing/future/incoherent payment times make period results incomplete; never substitute another timestamp. Missing funding links also mark period breakdowns incomplete. Stored-total differences remain visible. Invalid delivery/completion data withholds affected delivered/balance figures; negative balances are never clamped. Display only generic aggregate integrity warnings, never corrupt values or private references. Empty valid results display zero counts and `0.00` SDG.
- Use scalar allowlisted queries and a presentation-only report DTO. Never select applicant identity, requested amount, documents, reviewer assignment, donor data, provider internals, idempotency/capability values, encrypted fields, messages, receiving details/methods, notes, or private UUID references. Proof checks use SQL existence predicates only. Report views never receive sensitive models or unrestricted rows.
- Record one minimal `reports.viewed` audit with the viewing actor only (no subject, filters, totals, period dates, request payload, references, or private information). Normal audit action/creation metadata remains. Audit failure rolls back the audit transaction and withholds the report using a generic private failure. The audit is the only business-database write; no lifecycle changes, notifications, or repairs occur.
- Apply the named 10-per-minute account throttle. All responses, including redirects, validation, authorization, throttle, and failures, use `Cache-Control: no-store, private`, `Pragma: no-cache`, `Referrer-Policy: no-referrer`, `X-Content-Type-Options: nosniff`, and `X-Robots-Tag: noindex, nofollow`. Errors must remain generic even with debug enabled and must not log request/SQL/private context.
- Add the `donations(status, paid_at, id)` index in a new migration; operational application requires separate authorization. Existing SQLite Campaign decimal affinity can lose stored precision at very large amounts; reports must flag unrepresentable stored values or ledger differences, not round donations to match.
- Retain the current bilingual accessible application layout with desktop/mobile authorized Reports links. Final design review may reuse the report DTO and definitions without changing financial semantics.

The automated test environment is isolated in-memory SQLite; no disposable MariaDB runtime test connection is configured. Before operational acceptance, verify report session-timezone preservation on a disposable MariaDB database with both UTC and non-UTC writer sessions, mixed TIMESTAMP/DATETIME fields, completed problem/resume histories, and donation midnight boundaries. Offline connection-contract tests do not substitute for that engine verification.

## 9. Deferred and out-of-scope features

- Real payment gateways and processing of real funds.
- BigQuery or another operational database in place of MySQL/MariaDB.
- Email notifications.
- Administrator specialization or assignment by category. The authorization design must remain extensible so this can be added later.
- Antivirus and malware scanning for Help Application documents. The first version's explicit `accepted_unscanned` state and compensating controls apply until scanning is introduced; adding a scanner must preserve historical state honestly.
- Applicant removal of supporting documents after submission. Such removal requires a future authorized administrator workflow with a documented reason.
- Inline rendering of arbitrary supporting-document PDFs.

### Approved Help Application implementation sequence

1. Record the approved submission decisions in this requirements document.
2. Implement a separate internal-notification and identity-duplicate-warning data foundation.
3. Implement the applicant `draft` to `pending` submission using those foundations.
4. Implement administrator review workflows in later bounded increments.
5. Keep email notifications deferred.

## 10. Acceptance principles

- The first version implements only the approved features above and does not invent additional product scope.
- All public browsing, donation, application, review, campaign, refund, delivery, administration, and reporting rules behave consistently with their canonical machine-readable statuses, stated permissions, and lifecycles; campaign publication uses `active` with a separate `published_at` value.
- Sensitive data never appears in public content, private files require owner or authorized-administrator access, and no real payment credentials are collected or stored. Help Application evidence remains on a dedicated private disk and never becomes Campaign content or files.
- The first version explicitly distinguishes structurally validated `accepted_unscanned` evidence from future malware-scanned `clean` evidence. It never claims unscanned files are malware-safe, and its eligibility policy can be replaced when scanning is introduced.
- Financial totals and lifecycle transitions are transactional, idempotent where required, auditable, and covered by feature tests. Refunds can reactivate an underfunded campaign only before aid delivery; after delivery begins, corrections use separately audited administrative adjustments and delivered aid never exceeds valid raised funds.
- Rejected applicants must choose between appeal and a closed rejection followed by a new application; the two paths cannot remain open together, and a new application ends the prior appeal option.
- Duplicate detection based on verified identity information warns administrators and provides authorized related-application links without automatically rejecting an applicant; every decision remains documented and administrative.
- Regular database and required-file backups are protected from public access, and their documented recovery procedure is testable.
- Demonstration data supports the final presentation without weakening production-oriented security controls.
- Changes preserve the existing public interface unless a task explicitly authorizes UI changes.
