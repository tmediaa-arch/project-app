# گزارشِ تطابقِ نیازمندی‌ها با پیاده‌سازی

> مقایسهٔ سندِ `docs/02-functional-requirements.md` و `docs/03-domain-model.md`
> با وضعیتِ فعلیِ کد در سه لایه: دیتابیس/مدل، فیلامنت، فرانت‌اند.

تاریخ گزارش: ۲۰۲۶-۰۵-۲۱ — برنچ `claude/analyze-project-docs-ILcvq`

## خلاصهٔ اجرایی

| لایه | درصدِ پوششِ تخمینی | نکته |
|---|---|---|
| دیتابیس و مدل (سند ۰۳) | **۹۷٪** | تقریباً کاملِ entityها و pivotها موجود؛ کمبودها در observerها/queueها و چند فلگِ ممیزی است. |
| پنل فیلامنت (F-SA-1..10) | **۸۵٪** | همهٔ resourceهای اصلی موجود؛ کمبودها در jobهای یادآور، broadcast و reset password. |
| فرانت‌اند (سند ۰۲) | **۹۰٪** | همهٔ ۱۶ ماژول هر دو نسخهٔ desktop و mobile دارند؛ کمبودها عمدتاً یک «صفحهٔ دستیار/اعلان» و برخی فلوهای کم‌مصرف است. |

---

## ۱) لایهٔ دیتابیس و مدل (سند ۰۳)

### ۱.۱ ساختار

- **migrations مرکزی:** ۱۱ فایل در `database/migrations/` (system_admins، plans، subscriptions، billing، branding، support، audit، tenants، domains، signup_requests و …)
- **migrations مستأجر:** ۱۴ فایل در `database/migrations/tenant/` (هویت، پروژه، CRM، چت، نظرسنجی، وظیفه، جلسه، نامه، یادداشت، عرضی و چند الحاقیه).
- **مدل‌های Central:** ۱۳ کلاس در `app/Models/Central/`.
- **مدل‌های Tenant:** ۶۰ کلاس در `app/Models/Tenant/`.

### ۱.۲ موجودیت‌های مرکزی (سند ۳.۳.۱ و ۳.۴.۱)

| موجودیت | وضعیت |
|---|---|
| Tenant، Domain، Branding | ✅ |
| Plan، Subscription، PlanChange | ✅ |
| Invoice، Payment | ✅ |
| SystemAdmin | ✅ |
| SupportTicket، SupportMessage | ✅ |
| PlatformAuditLog | ✅ |
| SignupRequest | ✅ (افزودنیِ تأیید‌شده) |

**۱۰۰٪** موجودیت‌های مرکزی پیاده شده‌اند.

### ۱.۳ موجودیت‌های مستأجر (سند ۳.۳.۲ تا ۳.۳.۶ و ۳.۴.۲)

تمامِ گروه‌های زیر کامل پیاده‌سازی‌شده‌اند: **هویت** (User، Invitation، PermissionGrant، LoginAudit، UserSubstitution، OrganizationalPosition)؛ **گفتگو** (Conversation، ConversationMember، Message، MessageReadReceipt، OnlineMeeting، OnlineMeetingParticipant)؛ **نظرسنجی** (Poll با ستونِ `state` ✅، PollQuestion، PollOption، PollVote)؛ **پروژه و بُرد** (Project، ProjectMember، ProjectGroupCategory، ProjectGroupAssignment، Board، BoardColumn، Phase، GanttChart)؛ **وظیفه** (Task، TaskAssignee، ChecklistItem، RecurrenceRule، TaskReport، TaskVisit، TaskDependency)؛ **جلسه** (MeetingMinute، MeetingAgendaItem، MeetingResolution، MeetingParticipant، MeetingReport)؛ **نامه/دبیرخانه** (Letter، LetterRecipient، Paraph، LetterRegistry، RegistrySeries، LetterCustomerLink)؛ **CRM** (CustomerFile، CustomerFileMember، PhoneNumber، Representative، CallReport، SalesOpportunity، FinancialDocument)؛ **یادداشت** (Note، NoteChecklistItem)؛ **عرضی** (Label، Attachment، Mention، Bookmark، Pin، ActivityLog، ImportJob، PresenceLog).

**۱۷/۱۷ pivot tables** مستندِ سند ۳.۱۰ موجود است.

### ۱.۴ ماشین‌های حالت (سند ۳.۵)

| موجودیت | ستون | کلاس State |
|---|---|---|
| Tenant | `status` ✅ | کلاسِ Spatie ندارد — اعمال در سرویس |
| Subscription | `status` ✅ | همان |
| Domain | `verification_status` ✅ | همان |
| Task | `state` ✅ | همان |
| MeetingMinute | `state` ✅ | همان |
| Note | `state` ✅ | همان |
| Poll | `state` ✅ | همان |
| Letter | پرچم‌های جداگانه | فاقدِ enum واحد |

تمامِ ستون‌ها هستند ولی `spatie/laravel-model-states` رسماً استفاده نشده — transitions در سرویس‌ها/کنترلر کنترل می‌شود.

### ۱.۵ الگوریتم پیشرفت وزنی (سند ۳.۷)

- `app/Services/ProjectProgressService.php` پیاده شده ✅
- `app/Observers/TaskObserver.php::recompute()` به‌صورت خودکار آن را تریگر می‌کند ✅
- ستونِ کش‌شدهٔ `projects.progress_percent` به‌روز می‌شود ✅

### ۱.۶ کمبودهای دیتابیس و مدل

| # | مورد | شدت |
|---|---|---|
| ۱ | عدم استفادهٔ رسمی از `spatie/laravel-model-states` | متوسط — رفتاری معادل دستی پیاده است |
| ۲ | فقدانِ JobهایSubscription expiry reminder در `app/Jobs/` (پوشهٔ Jobs وجود ندارد) | متوسط |
| ۳ | فاقدِ Listener برای هم‌گام‌سازیِ `tenants.storage_used_bytes`، `tenants.user_count`، `tenants.last_activity_at` | متوسط |
| ۴ | فاقدِ مدلِ Eloquent مستقل برای `notifications` (جدول هست، Notification class جداگانه نیست) | کم — Laravel notifications stack کافی است |
| ۵ | ActivationCode در سند ۰۳ ذکر نشده ولی در کد هست (افزوده، نه کاستی) | اطلاعی |

---

## ۲) پنل فیلامنت (F-SA-1..10)

### ۲.۱ Resources و Widgetهای موجود

| نوع | تعداد | فایل‌ها |
|---|---|---|
| Resources | ۹ | Tenants، Plans، Subscriptions، Invoices، Payments، SupportTickets، PlatformAuditLogs، SystemAdmins، SignupRequests |
| Widgets | ۴ | PlatformStatsOverview، PlanDistributionChart، RevenueTrendChart، PlatformAlertsTable |
| Pages | ≥۱ | CreateTenant و … |
| Relation Managers | چند مورد | Domains، Subscriptions، Invoices، AuditLogs، Messages |

### ۲.۲ تطابقِ F-SA با کد

| کد | نیازمندی | وضعیت | شواهد |
|---|---|---|---|
| F-SA-1 | داشبورد KPI (مستأجران، اشتراک، درآمد، پشتیبانی) | ✅ | چهار ویجت موجود |
| F-SA-2 | provisioning مستأجر + ساختِ owner + پیامِ خوش‌آمد | ✅ (با SMS، نه ایمیل) | `Services/TenantProvisioner.php::provisionFromSignup` + `notifyOwner` با Kavenegar |
| F-SA-3 | تعریفِ پلن و feature flags | ✅ | `PlanResource` با feature_flags array |
| F-SA-4 | مدیریتِ اشتراک، تمدید، ارتقا/تنزل | ⚠️ | CRUD موجود ولی **یادآورِ انقضای پیشاپیش** نیست |
| F-SA-5 | مدیریتِ دامنه‌ها (سفارشی، DNS verification) | ✅ | `DomainVerificationService` + RelationManager |
| F-SA-6 | مشاهده/تغییرِ کاربر، impersonation، reset password | ⚠️ | Impersonation ✅ با `PlatformAuditService`؛ **reset password یا قفل کاربر** ندارد |
| F-SA-7 | مانیتورینگ پلتفرم (health، استفاده، sentry) | ⚠️ | KPI ویجت‌ها ✅ — **healthcheck/sentry** یکپارچه نیست |
| F-SA-8 | کمپین/پیامِ سراسری به مستأجران | ❌ | چنین موجودیتی در کد و فیلامنت یافت نشد |
| F-SA-9 | ممیزی اقداماتِ اپراتور | ✅ | `PlatformAuditLogResource` فقط‌خواندنی + سرویس `PlatformAuditService` |
| F-SA-10 | تنظیماتِ سراسری (SMS، ایمیل، خدمات خارجی) | ⚠️ | SMS/Otp/Alocom سرویس‌ها هست؛ **صفحهٔ Settings فیلامنت** ندارد |

### ۲.۳ کمبودهای فیلامنت

| # | مورد | شدت |
|---|---|---|
| ۱ | F-SA-8 — قابلیتِ ارسالِ پیامِ سراسری/notice به همهٔ مستأجران | بالا |
| ۲ | F-SA-4 — Job یا Notification برای یادآورِ پیشاپیشِ انقضای اشتراک | بالا |
| ۳ | F-SA-6 — اکشنِ Reset Password / Lock Account برای کاربرانِ مستأجر | متوسط |
| ۴ | F-SA-7 — اتصال به healthcheck/Sentry/system metrics | متوسط |
| ۵ | F-SA-10 — صفحهٔ Settings برای پیکربندیِ SMS/Email | پایین (env-based کافی است) |

---

## ۳) فرانت‌اند (سند ۰۲)

### ۳.۱ تعدادِ صفحات

- **Desktop:** ۱۷ صفحهٔ React در `resources/js/pages/`
- **Mobile:** ۱۵ صفحهٔ React در `resources/js/pages/mobile/`
- **Routing:** `router.tsx` با الگوی `<Picker desktop mobile />` برای انتخابِ خودکار

### ۳.۲ تطابقِ ماژول‌ها

| ماژول | Desktop | Mobile | وضعیت |
|---|---|---|---|
| ۲.۲ احراز هویت (Login، OTP، 2FA، Forgot، Recovery) | ✅ | ✅ Responsive | ✅ |
| ۲.۳ میزکار | WorkspacePage | MWorkspacePage | ✅ |
| ۲.۴ پروفایل | ProfilePage | MProfilePage | ✅ |
| ۲.۵ داشبورد | DashboardPage | MDashboardPage | ✅ |
| ۲.۶ چت — voice (waveform)، poll، call، pin، reply، edit، mention | ChatPage | MChatPage | ✅ |
| ۲.۷ پروژه‌ها (board، gantt، اعضا، فاز، رنگ، آرشیو، پین) | ProjectsListPage، ProjectBoardPage | MProjectsListPage، MProjectBoardPage | ✅ |
| ۲.۸ وظایف (checklist، assignees، state، approver، recurrence، weight) | TasksPage | MTasksPage | ✅ (F-TASK-5 با role=approver پیاده) |
| ۲.۹ گانت | ProjectBoardPage (lazy GanttChart) | MProjectBoardPage (GanttTab سادهٔ موبایل) | ⚠️ ویرایش روی موبایل محدود است |
| ۲.۱۰ جلسات (advanced minutes، resolution، signature) | MeetingsPage | MMeetingsPage | ✅ |
| ۲.۱۱ نامه‌ها (Paraph، Registry، شمارهٔ صادره) | LettersPage | MLettersPage | ✅ F-LET-9 موجود |
| ۲.۱۲ یادداشت‌ها | NotesPage | MNotesPage | ✅ |
| ۲.۱۳ CRM (پرونده، تماس، فرصت، سند مالی، مانیتورینگ فروش/مالی) | CrmPage | MCrmPage | ⚠️ مانیتورینگ‌ها به‌عنوان placeholder UI، API aggregate ندارد |
| ۲.۱۴ نظرسنجی | درونِ ChatPage | درونِ MChatPage | ✅ |
| ۲.۱۵ Import (Trello/Excel) | ImportPage | MImportPage | ✅ |
| ۲.۱۶ مانیتورینگ تیم (۴ نمودار + member detail) | MonitoringPage | MMonitoringPage | ✅ |
| ۲.۱۷ دستیار/اعلان | فقط drawerِ Notifications در AppShell | فقط drawerِ Notifications در MobileShell | ⚠️ صفحهٔ مستقل بات/دستیار نیست |

### ۳.۳ کمبودهای مشخصِ فرانت‌اند

| # | ویژگیِ سند | شدت |
|---|---|---|
| ۱ | **F-ASST-1 — صفحه/ویوی بات دستیار** (`is_bot` در DB ✅، `AssistantBotService` ✅، **UI ندارد**) | بالا |
| ۲ | **F-CRM-8 — مانیتورینگ فروش/مالی واقعی** (Tabها در UI هستند ولی فقط placeholderِ صفر؛ نیاز به aggregate endpoint و چارت) | بالا |
| ۳ | ویرایش‌پذیریِ Gantt در نسخهٔ موبایل (فقط خواندنی است) | متوسط |
| ۴ | صفحهٔ تخصصیِ Notifications inbox با فیلتر «همه/خوانده‌نشده» (الان فقط drawer سبکِ نوار بالاست) | متوسط |
| ۵ | پرچم‌گذاریِ مرور پایان‌یافتنِ اشتراک در شِلِ مشتری (الان فقط `unread_count` اعلان) | پایین |
| ۶ | F-ASST-3 — اعلان وابستگی برای انجام‌دهندگانِ وظیفهٔ وابسته در UI | پایین (DB+API هست) |
| ۷ | F-CHAT-15 — تماسِ گروهیِ ویدئویی WebRTC (الان فقط لینکِ ساخته‌شده باز می‌شود) | متوسط |

---

## ۴) جمع‌بندی و توصیه

### آنچه کاملاً آماده است

- مدلِ دامنه و دیتابیس (هر دو سطحِ مرکزی و مستأجر) عملاً کامل.
- پنلِ فیلامنت برای provisioning، اشتراک، پلن، فاکتور، ممیزی و impersonation.
- ۱۶ ماژولِ اپلیکیشن مشتری در هر دو نسخهٔ desktop و mobile به‌اتصالِ API.
- پیشرفتِ وزنیِ خودکار از طریقِ Observer.
- ضبط و پخشِ پیامِ صوتی با waveform مبتنی بر wavesurfer.js.

### اولویتِ پیشنهادی برای بستنِ شکاف‌ها

**اولویت ۱ — کوتاه‌مدت (هفته‌ای):**
- صفحهٔ Notifications/Assistant کامل در فرانت‌اند (F-ASST-1، F-ASST-2).
- aggregate endpoint و چارت‌های واقعی برای مانیتورینگ فروش/مالی CRM (F-CRM-8).
- Reset Password / Lock Account برای کاربر در فیلامنت (F-SA-6).

**اولویت ۲ — میان‌مدت (دو هفته):**
- Job یادآورِ انقضای اشتراک با Notification (F-SA-4).
- صفحهٔ Broadcast/کمپین به مستأجران در فیلامنت (F-SA-8).
- WebRTC کامل برای تماس‌های گروهی (F-CHAT-15).

**اولویت ۳ — بلندمدت:**
- یکپارچه‌سازی Sentry و healthcheck (F-SA-7).
- مهاجرت اختیاری به `spatie/laravel-model-states` برای رسمی‌سازیِ transitions.

---

*منابع: کد در `app/Models/*`, `database/migrations/*`, `app/Filament/*`, `app/Services/*`, `resources/js/pages/*` در commit جاری.*
