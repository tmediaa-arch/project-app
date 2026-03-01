# ۳. مدل دامنه و داده

این سند، موجودیت‌های دامنه، روابط، ماشین‌های حالت و الگوریتم‌های کلیدی را
تعریف می‌کند. مدل از مقالات راهنمای کاربر استنتاج شده و سپس با
**قواعد ساختاری توسعه** که کارفرما تثبیت کرده هم‌راستا شده است
([§۳.۲](#۳۲-معماری-چندمستأجری-دیتابیسبهازایمستأجر)). نام فیلدها و
کاردینالیتی‌ها استدلال مهندسی‌اند و باید پیش از پیاده‌سازی اعتبارسنجی
شوند.

> **این نسخه، مدل «یک دیتابیس مشترک + `workspace_id`» را به‌طور کامل
> کنار می‌گذارد.** معماری جدید **دیتابیس‌به‌ازای‌مستأجر** (با
> `stancl/tenancy`) است. این تغییر، مدل دامنه را به دو لایه می‌شکند:
> یک **پایگاه‌دادهٔ مرکزی** و یک **پایگاه‌دادهٔ مجزا برای هر مشتری**.

نمودارها به انگلیسی (شناسه‌های ASCII) رسم شده‌اند تا در Mermaid درست رندر
شوند؛ متن توضیحی فارسی است. این موجودیت‌ها مستقیماً به **مدل‌های Eloquent
و مهاجرت‌های Laravel** نگاشت می‌شوند ([§۳.۸](#۳۸-نگاشت-به-laravel-و-stancl)).

## ۳.۱ زمینه‌های محدود (Bounded Contexts)

دامنه به زمینه‌های زیر تقسیم می‌شود. ستون **پایگاه‌داده** تعیین می‌کند هر
زمینه در کدام لایه ذخیره می‌شود — این، تفاوت بنیادین این نسخه است.

| زمینه | پایگاه‌داده | موجودیت‌های اصلی |
|-------|:-----------:|-------------------|
| **پلتفرم و مستأجری** | مرکزی | Tenant، Domain، Branding، SystemAdmin، PlatformAuditLog |
| **اشتراک و صورت‌حساب** | مرکزی | Plan، Subscription (لایسنس)، PlanChange، Invoice، Payment، SupportTicket، SupportMessage |
| **هویت و میزکار** | مستأجر | User، OrganizationalPosition، Invitation، Session، PermissionGrant، WorkspaceProfile، UserSubstitution |
| **گفتگو (مشترک)** | مستأجر | Conversation، ConversationMember، Message، ReadReceipt، Poll، PollQuestion، PollOption، Vote |
| **پروژه** | مستأجر | Project، ProjectMember، ProjectGroupCategory، ProjectGroupAssignment، Board، BoardColumn، Phase، GanttChart، TaskDependency |
| **وظیفه** | مستأجر | Task، TaskAssignee، ChecklistItem، RecurrenceRule، TaskReport، TaskHistory، TaskVisit |
| **جلسه** | مستأجر | OnlineMeeting، OnlineMeetingParticipant، MeetingMinute، MeetingAgendaItem، MeetingResolution، MeetingParticipant، MeetingReport |
| **نامه** | مستأجر | Letter، LetterRecipient، Paraph، LetterRegistry، RegistrySeries، LetterCustomerLink |
| **یادداشت** | مستأجر | Note، NoteChecklistItem |
| **CRM** | مستأجر | CustomerFile، PhoneNumber، Representative، CallReport، SalesOpportunity، FinancialDocument |
| **عرضی** | مستأجر | Label، Attachment، Mention، Notification، Bookmark، Pin، ImportJob، PresenceLog، ActivityLog |

این تقسیم‌بندی، مرزِ ماژول‌های بک‌اند را هم تعیین می‌کند
([معماری](./04-architecture.md)).

## ۳.۲ معماری چندمستأجری — دیتابیس‌به‌ازای‌مستأجر

این، تصمیمِ معماریِ بنیادینِ محصول است و جایگزین مدل قبلیِ «یک دیتابیس
مشترک» می‌شود.

### مدل دولایه

```mermaid
flowchart TB
    subgraph Central["پایگاه‌دادهٔ مرکزی (یکی برای کل پلتفرم)"]
        T["tenants — مشتریان"]
        D["domains — دامنه‌ها"]
        PL["plans / subscriptions / invoices"]
        SA["system_admins / support / audit"]
    end
    subgraph TenantDBs["پایگاه‌دادهٔ مستأجر (یکی برای هر مشتری)"]
        DB1[("DB مشتری A\nکاربران، پروژه‌ها،\nوظایف، نامه‌ها، CRM …")]
        DB2[("DB مشتری B")]
        DB3[("DB مشتری C")]
    end
    T -. "هر مستأجر یک DB" .-> DB1
    T -. .-> DB2
    T -. .-> DB3
    D -. "میزبان درخواست → مستأجر" .-> T
```

- **پایگاه‌دادهٔ مرکزی** — یک دیتابیس برای کل پلتفرم. فقط دادهٔ
  **اپراتوریِ** SaaS را نگه می‌دارد: فهرست مشتریان، دامنه‌ها، پلن‌ها،
  اشتراک‌ها، فاکتورها، اپراتورها، تیکت‌های پشتیبانی و لاگ ممیزی پلتفرم.
  **هیچ دادهٔ کسب‌وکارِ مشتری در این دیتابیس نیست.**
- **پایگاه‌دادهٔ مستأجر** — برای **هر مشتری یک دیتابیس کاملاً مجزا**.
  همهٔ دادهٔ آن مشتری (کاربران، پروژه‌ها، وظایف، گفتگوها، نامه‌ها،
  پرونده‌های مشتری، یادداشت‌ها …) این‌جاست. **هیچ ستون `workspace_id` و
  هیچ Global Scope‌ای وجود ندارد** — خودِ مرزِ دیتابیس، ایزولاسیون است.

### تطبیق با مفهوم «میزکار»

در مدل قبلی، موجودیتِ `Workspace` هم مرزِ مستأجری بود و هم تنظیمات سازمان
را نگه می‌داشت. اکنون این موجودیت **می‌شکند**:

- مرزِ مستأجری و چرخهٔ عمر اکانت → موجودیت مرکزیِ **`Tenant`**.
- تنظیمات و مشخصات سازمان (نام نمایشی، مالک، پیش‌فرض‌ها) → موجودیتِ
  تک‌نمونه‌ایِ **`WorkspaceProfile`** درون دیتابیس مستأجر.
- ظاهر سفیدبرچسب (وایت‌لیبل) → موجودیت مرکزیِ **`Branding`**.

**هر مستأجر دقیقاً یک میزکار است.** مفهوم «چند میزکار برای یک کاربر» و
«سوییچ میزکار» (`F-WS-1` قدیمی) **حذف می‌شود**؛ کاربران درون دیتابیس
مستأجر تعریف می‌شوند و سراسری نیستند — یک فرد که در دو سازمان کار می‌کند،
دو اکانت کاملاً مجزا (در دو دیتابیس) دارد. در متن، «میزکار» همان مستأجر
است.

### تشخیص مستأجر

- هر مستأجر با یک یا چند **`Domain`** (زیردامنهٔ ما یا دامنهٔ سفارشیِ
  مشتری) شناخته می‌شود.
- یک **Middleware** میزبانِ درخواست (HTTP Host) را به `Domain` و سپس به
  `Tenant` نگاشت می‌کند، اتصال دیتابیس را به DB همان مستأجر **سوییچ**
  می‌کند، و بقیهٔ چرخهٔ درخواست در زمینهٔ آن مستأجر اجرا می‌شود.
- چون شناسایی پیش از احراز هویت رخ می‌دهد، صفحات پیش‌از‌ورود (ورود،
  ثبت‌نام) هم با ظاهر سفیدبرچسبِ همان مشتری رندر می‌شوند.

### Provisioning و دسترسی اپراتور

- هنگام ساخت اکانت مشتری توسط اپراتور، Stancl یک **دیتابیس جدید** می‌سازد،
  **مهاجرت‌های مستأجر** را اجرا می‌کند و کاربرِ **مالک** را seed می‌کند.
- مدیر سامانه روی **دیتابیس مرکزی** کار می‌کند. برای پشتیبانی/عیب‌یابی
  می‌تواند به دیتابیس یک مستأجرِ مشخص متصل شود (Impersonation) — هر چنین
  دسترسی در `PlatformAuditLog` ثبت می‌شود.
- **گزارش میان‌مستأجری بدون کوئریِ میان‌دیتابیسی:** آمار کلانِ پنل مدیر
  سامانه از شمارنده‌های **denormalized** روی رکورد مرکزیِ `Tenant`
  (`storage_used_bytes`، `user_count`، `last_activity_at`) خوانده می‌شود؛
  این شمارنده‌ها با رویداد از سمت مستأجر به‌روزرسانی می‌شوند.

### چرا دیتابیس‌به‌ازای‌مستأجر

| انگیزه | توضیح |
|--------|-------|
| ایزولاسیون داده | هر مشتری **مالک دیتابیس خودش** است؛ ایزولاسیون فیزیکی، قوی‌تر از اسکوپِ سطری است. |
| دامنهٔ اختصاصی | هر مستأجر می‌تواند دامنهٔ سفارشی خودش را وصل کند. |
| سفیدبرچسب | برندِ هر مشتری مستقل است؛ مرزِ فیزیکی، نشت برند/داده را ناممکن می‌کند. |
| پشتیبان و خروجی | پشتیبان‌گیری، بازیابی و خروجی‌گرفتنِ داده **به‌ازای هر مشتری** ساده می‌شود. |
| on-premise | استقرارِ تک‌مستأجریِ اختصاصی، حالتِ خاصِ همین مدل است. |

**بده‌بستان‌ها (که در این سند مدیریت شده‌اند):** گزارش میان‌مستأجری
نیازمند شمارندهٔ denormalized است؛ مهاجرت‌ها باید روی **همهٔ** دیتابیس‌های
مستأجر اجرا شوند؛ موجودیت‌های مرکزی و مستأجر نباید کلید خارجیِ
میان‌دیتابیسی داشته باشند (ارجاع‌ها با شناسهٔ ساده).

## ۳.۳ نمودار ERD

به‌دلیل اندازه، ERD به چند بخش تقسیم شده است. ابتدا دیتابیس مرکزی، سپس
دیتابیس مستأجر.

### ۳.۳.۱ پایگاه‌دادهٔ مرکزی — مستأجری، اشتراک و پلتفرم

```mermaid
erDiagram
    Tenant {
        bigint id PK
        string name
        string slug UK
        string database_name UK
        bigint plan_id FK
        string status
        bigint storage_used_bytes
        int user_count
        datetime last_activity_at
        datetime created_at
    }
    Domain {
        bigint id PK
        bigint tenant_id FK
        string hostname UK
        string type
        bool is_primary
        string verification_status
    }
    Branding {
        bigint id PK
        bigint tenant_id FK
        string app_name
        string logo_path
        string favicon_path
        string primary_color
        string accent_color
        string login_background_path
        string email_sender_name
        bool show_powered_by
    }
    Plan {
        bigint id PK
        string name
        int tier
        decimal price
        string currency
        string billing_cycle
        int user_limit
        bigint storage_quota_bytes
        json feature_flags
        bool is_active
    }
    Subscription {
        bigint id PK
        bigint tenant_id FK
        bigint plan_id FK
        string license_key UK
        date starts_at
        date expires_at
        string status
    }
    PlanChange {
        bigint id PK
        bigint tenant_id FK
        bigint from_plan_id FK
        bigint to_plan_id FK
        string change_type
        bigint system_admin_id FK
        datetime changed_at
    }
    Invoice {
        bigint id PK
        bigint tenant_id FK
        bigint subscription_id FK
        decimal amount
        string status
        date issued_at
        date due_at
    }
    Payment {
        bigint id PK
        bigint invoice_id FK
        decimal amount
        string method
        string reference
        datetime paid_at
    }
    SystemAdmin {
        bigint id PK
        string name
        string email UK
        string role
        bool is_active
    }
    SupportTicket {
        bigint id PK
        bigint tenant_id FK
        string subject
        string priority
        string status
        bigint assigned_admin_id FK
    }
    SupportMessage {
        bigint id PK
        bigint ticket_id FK
        string author_type
        bigint author_id
        text body
    }
    PlatformAuditLog {
        bigint id PK
        bigint system_admin_id FK
        bigint tenant_id FK
        string action
        text reason
        datetime created_at
    }

    Plan ||--o{ Tenant : "تخصیص فعلی"
    Plan ||--o{ Subscription : "خریداری‌شده در"
    Tenant ||--o{ Domain : "دامنه‌ها"
    Tenant ||--|| Branding : "ظاهر سفیدبرچسب"
    Tenant ||--o{ Subscription : "اشتراک‌ها"
    Tenant ||--o{ PlanChange : "تاریخچهٔ پلن"
    Tenant ||--o{ Invoice : "فاکتورها"
    Tenant ||--o{ SupportTicket : "تیکت‌ها"
    Tenant ||--o{ PlatformAuditLog : "دسترسی‌های ممیزی‌شده"
    Subscription ||--o{ Invoice : "فاکتور"
    Invoice ||--o{ Payment : "پرداخت‌ها"
    SupportTicket ||--o{ SupportMessage : "پیام‌ها"
    SystemAdmin ||--o{ SupportTicket : "رسیدگی می‌کند"
    SystemAdmin ||--o{ PlatformAuditLog : "اپراتور"
```

### ۳.۳.۲ پایگاه‌دادهٔ مستأجر — هویت و میزکار

```mermaid
erDiagram
    WorkspaceProfile {
        bigint id PK
        string display_name
        bigint owner_user_id FK
        string default_background
        bool background_shuffle
        json settings
    }
    User {
        bigint id PK
        string mobile UK
        string first_name
        string last_name
        string password_hash
        bool two_factor_enabled
        date birthday
        string role
        bigint position_id FK
        string status
        bool activity_hidden
        string avatar_path
        string notification_email
        datetime created_at
    }
    OrganizationalPosition {
        bigint id PK
        string title
    }
    Invitation {
        bigint id PK
        string mobile
        string type
        string status
        bigint invited_by FK
        datetime expires_at
    }
    PermissionGrant {
        bigint id PK
        bigint user_id FK
        string permission_key
    }
    Session {
        bigint id PK
        bigint user_id FK
        string device
        string ip_address
        bool was_successful
        datetime last_active_at
    }
    UserSubstitution {
        bigint id PK
        bigint from_user_id FK
        bigint to_user_id FK
        json scopes
        bigint performed_by FK
        datetime performed_at
    }

    WorkspaceProfile ||--|| User : "مالک میزکار"
    OrganizationalPosition ||--o{ User : "سمت سازمانی"
    User ||--o{ PermissionGrant : "مجوزهای ریز"
    User ||--o{ Session : "نشست‌ها و سابقهٔ ورود"
    User ||--o{ Invitation : "دعوت‌کننده"
    User ||--o{ UserSubstitution : "جانشینی"
```

### ۳.۳.۳ پایگاه‌دادهٔ مستأجر — گفتگو و نظرسنجی

```mermaid
erDiagram
    Conversation {
        bigint id PK
        string type
        string title
        string icon
        bigint creator_id FK
        bigint project_id FK
        bigint customer_file_id FK
    }
    ConversationMember {
        bigint id PK
        bigint conversation_id FK
        bigint user_id FK
        string role
        bool notifications_enabled
    }
    Message {
        bigint id PK
        bigint conversation_id FK
        bigint sender_id FK
        string type
        text body
        bigint reply_to_id FK
        datetime sent_at
        bool edited
    }
    ReadReceipt {
        bigint id PK
        bigint message_id FK
        bigint user_id FK
        datetime read_at
    }
    Poll {
        bigint id PK
        bigint conversation_id FK
        bigint creator_id FK
        string mode
        string state
        bool is_template
    }
    PollQuestion {
        bigint id PK
        bigint poll_id FK
        string text
        int order
    }
    PollOption {
        bigint id PK
        bigint question_id FK
        string text
        bool is_correct
    }
    Vote {
        bigint id PK
        bigint option_id FK
        bigint user_id FK
        datetime voted_at
    }

    Conversation ||--o{ ConversationMember : "اعضا"
    Conversation ||--o{ Message : "پیام‌ها"
    Conversation ||--o{ Poll : "نظرسنجی‌ها"
    Message ||--o{ ReadReceipt : "رسید خواندن"
    Message ||--o| Message : "پاسخ به"
    Poll ||--o{ PollQuestion : "سؤالات"
    PollQuestion ||--o{ PollOption : "گزینه‌ها"
    PollOption ||--o{ Vote : "آرا"
```

### ۳.۳.۴ پایگاه‌دادهٔ مستأجر — پروژه و وظیفه

```mermaid
erDiagram
    Project {
        bigint id PK
        string title
        string type
        string status
        json advanced_settings
        decimal progress_percent
        datetime archived_at
        datetime deleted_at
    }
    ProjectMember {
        bigint id PK
        bigint project_id FK
        bigint user_id FK
        string role
        bool gantt_readonly
        bool monitoring_only
        datetime last_visited_at
    }
    ProjectGroupCategory {
        bigint id PK
        string title
    }
    ProjectGroupAssignment {
        bigint id PK
        bigint project_id FK
        bigint project_group_category_id FK
    }
    Board {
        bigint id PK
        bigint project_id FK
        decimal progress_percent
    }
    BoardColumn {
        bigint id PK
        bigint board_id FK
        string title
        string preset_type
        int position
        decimal progress_percent
        bool is_done_column
    }
    Phase {
        bigint id PK
        bigint project_id FK
        string title
        int position
    }
    GanttChart {
        bigint id PK
        bigint project_id FK
        bool is_enabled
    }
    TaskDependency {
        bigint id PK
        bigint predecessor_task_id FK
        bigint dependent_task_id FK
        bool is_valid
    }
    Task {
        bigint id PK
        bigint project_id FK
        bigint creator_id FK
        bigint board_column_id FK
        bigint phase_id FK
        string title
        string state
        int progress_percent
        decimal weight
        datetime due_at
        int board_position
        bool is_template
        bool is_shared
    }
    TaskAssignee {
        bigint id PK
        bigint task_id FK
        bigint user_id FK
        string role
        datetime completed_at
    }
    ChecklistItem {
        bigint id PK
        bigint task_id FK
        string text
        bool is_done
        int position
    }
    RecurrenceRule {
        bigint id PK
        bigint task_id FK
        string frequency
        string end_condition
    }
    TaskReport {
        bigint id PK
        bigint task_id FK
        bigint author_id FK
        text body
    }
    TaskVisit {
        bigint id PK
        bigint task_id FK
        bigint user_id FK
        int visit_count
        datetime last_visited_at
    }

    Project ||--o{ ProjectMember : "اعضا (واسط)"
    Project ||--o{ ProjectGroupAssignment : "گروه‌بندی (واسط)"
    ProjectGroupCategory ||--o{ ProjectGroupAssignment : "شامل پروژه‌ها"
    Project ||--|| Board : "بُرد"
    Project ||--o{ Phase : "فازها"
    Project ||--|| GanttChart : "گانت"
    Project ||--o{ Task : "وظایف"
    Board ||--o{ BoardColumn : "ستون‌ها"
    BoardColumn ||--o{ Task : "شامل"
    Phase ||--o{ Task : "شامل"
    Task ||--o{ TaskAssignee : "انجام‌دهندگان/تأییدکننده (واسط)"
    Task ||--o{ ChecklistItem : "چک‌لیست"
    Task ||--o| RecurrenceRule : "تکرار"
    Task ||--o{ TaskReport : "گزارش‌ها"
    Task ||--o{ TaskVisit : "ردیابی بازدید (واسط)"
    Task ||--o{ TaskDependency : "وابستگی (واسط خودارجاع)"
```

> **اصلاحات این نسخه (پیاده‌سازی‌شده):**
> - **`Board.progress_percent` و `BoardColumn.progress_percent`** — هر بُرد و
>   هر ستون، درصد پیشرفتِ خود را به‌صورت کش‌شده ذخیره می‌کند (پوششِ
>   F-PROJ-8 «نمودار پیشرفت به‌ازای هر ستون» و F-PROJ-11 «نمودار هر ستون»).
> - **`Project.status` + `archived_at`** — آرشیوِ پروژه به‌صورتِ صریح، جدا
>   از حذف‌نرم (`deleted_at`) مدل شده است.
> - **`ProjectMember.last_visited_at`** — مبنایِ بجِ «تغییرات از آخرین
>   بازدید» (F-PROJ-11)، per-user per-project.
> - **`BoardColumn.is_done_column`** — معناشناسیِ ستونِ «انجام‌شده» برای
>   import و تکمیلِ خودکار.
> - سابقهٔ وظیفه (TaskHistory پیشین) اکنون در جدولِ چندریختیِ یکپارچهٔ
>   `activity_logs` نگه‌داری می‌شود ([§۳.۶](#۳۶-دغدغههای-عرضی)).

### ۳.۳.۵ پایگاه‌دادهٔ مستأجر — جلسه و صورتجلسه

```mermaid
erDiagram
    OnlineMeeting {
        bigint id PK
        bigint conversation_id FK
        bigint project_id FK
        bigint starter_id FK
        string room_token
        datetime started_at
        datetime ended_at
    }
    MeetingMinute {
        bigint id PK
        bigint project_id FK
        bigint customer_file_id FK
        bigint creator_id FK
        string type
        string state
        string subject
        string location
        datetime held_at
        bool is_template
    }
    MeetingAgendaItem {
        bigint id PK
        bigint meeting_minute_id FK
        string text
        int position
    }
    MeetingResolution {
        bigint id PK
        bigint meeting_minute_id FK
        bigint task_id FK
        bigint assigned_user_id FK
        text text
    }
    MeetingParticipant {
        bigint id PK
        bigint meeting_minute_id FK
        bigint user_id FK
        string external_name
        string external_phone
        string role
        string attendance_status
        datetime signed_at
    }
    MeetingReport {
        bigint id PK
        bigint meeting_minute_id FK
        bigint author_id FK
        text body
    }

    MeetingMinute ||--o{ MeetingAgendaItem : "دستور جلسه"
    MeetingMinute ||--o{ MeetingResolution : "مصوبات"
    MeetingMinute ||--o{ MeetingParticipant : "شرکت‌کنندگان (واسط)"
    MeetingMinute ||--o{ MeetingReport : "گزارش‌ها"
    MeetingResolution ||--o| Task : "وظیفهٔ معادل"
```

> **اصلاحِ این نسخه:** `MeetingAttendance` و `MeetingSignature` و
> `MeetingMinuteHistory` به‌صورتِ جدول‌های جدا حذف شدند. حضوروغیاب
> (`attendance_status`) و امضا (`signed_at`) درونِ همان جدولِ واسطِ
> `meeting_participants` یکپارچه شدند؛ سابقهٔ ویرایشِ صورتجلسه از طریقِ
> جدولِ چندریختیِ یکپارچهٔ `activity_logs` نگه‌داری می‌شود.

### ۳.۳.۶ پایگاه‌دادهٔ مستأجر — نامه، CRM و یادداشت

```mermaid
erDiagram
    Letter {
        bigint id PK
        bigint author_id FK
        string subject
        text body
        bool archived
        bool replied
        bool forwarded
    }
    LetterRecipient {
        bigint id PK
        bigint letter_id FK
        bigint user_id FK
        string kind
        datetime read_at
    }
    Paraph {
        bigint id PK
        bigint letter_id FK
        bigint author_id FK
        string kind
        text body
    }
    LetterRegistry {
        bigint id PK
        bigint letter_id FK
        bigint series_id FK
        string direction
        string number
        date registered_at
    }
    RegistrySeries {
        bigint id PK
        string title
        string direction
        string prefix
        string suffix
        bigint next_number
    }
    LetterCustomerLink {
        bigint id PK
        bigint letter_id FK
        bigint customer_file_id FK
    }
    CustomerFile {
        bigint id PK
        string customer_name
        string business_name
        string address
        bigint conversation_id FK
        string status
    }
    PhoneNumber {
        bigint id PK
        bigint customer_file_id FK
        string number
        string label
    }
    Representative {
        bigint id PK
        bigint customer_file_id FK
        string name
        string phone
        string role
    }
    CallReport {
        bigint id PK
        bigint customer_file_id FK
        bigint author_id FK
        string direction
        text body
        datetime called_at
    }
    SalesOpportunity {
        bigint id PK
        bigint customer_file_id FK
        string title
        decimal value
        int probability
        bigint owner_id FK
    }
    FinancialDocument {
        bigint id PK
        bigint customer_file_id FK
        decimal amount
        string direction
        string instrument_type
        string settlement_status
        date document_date
    }
    Note {
        bigint id PK
        bigint owner_id FK
        string title
        text body
        string color
        string state
    }
    NoteChecklistItem {
        bigint id PK
        bigint note_id FK
        string text
        bool is_done
    }

    Letter ||--o{ LetterRecipient : "گیرندگان"
    Letter ||--o{ Paraph : "پاراف‌ها"
    Letter ||--o| LetterRegistry : "ثبت دبیرخانه"
    Letter ||--o{ LetterCustomerLink : "اتصال به پرونده"
    RegistrySeries ||--o{ LetterRegistry : "سری شماره‌گذاری"
    CustomerFile ||--o{ LetterCustomerLink : "نامه‌های متصل"
    CustomerFile ||--o{ PhoneNumber : "تلفن‌ها"
    CustomerFile ||--o{ Representative : "نمایندگان"
    CustomerFile ||--o{ CallReport : "گزارش تماس"
    CustomerFile ||--o{ SalesOpportunity : "فرصت فروش"
    CustomerFile ||--o{ FinancialDocument : "اسناد مالی"
    Note ||--o{ NoteChecklistItem : "چک‌لیست"
```

## ۳.۴ کاتالوگ موجودیت‌های کلیدی

در ادامه فقط موجودیت‌های با منطق غیربدیهی شرح داده می‌شوند. فیلدهای پایه
در ERD بالا دیده می‌شوند. همهٔ موجودیت‌های مستأجر `created_at`،
`updated_at` و (در صورت نیاز) `deleted_at` دارند؛ **هیچ‌کدام `workspace_id`
ندارند**.

### ۳.۴.۱ موجودیت‌های مرکزی

#### Tenant (مستأجر)
رکوردِ یک مشتری در دیتابیس مرکزی و مرزِ مستأجری. این، موجودیتِ `Tenant`
استاندارد `stancl/tenancy` است. `database_name` به دیتابیس اختصاصیِ آن
مشتری اشاره می‌کند. `status` ∈ {`provisioning`, `active`, `suspended`,
`deactivated`}. `plan_id` پلنِ فعالِ جاری است. سه شمارندهٔ
**denormalized** — `storage_used_bytes`، `user_count`،
`last_activity_at` — با رویداد از سمت مستأجر به‌روز می‌شوند تا پنل مدیر
سامانه بدون اتصال به DBهای مستأجر گزارش بدهد.

#### Domain (دامنه)
نگاشتِ یک میزبان (hostname) به یک مستأجر. `type` ∈ {`subdomain`,
`custom`}. زیردامنه‌ها (`acme.example.com`) هنگام ساخت بلافاصله فعال‌اند؛
دامنهٔ سفارشی (`panel.acme.com`) باید با تأیید DNS و صدور SSL راستی‌آزمایی
شود — `verification_status` ∈ {`pending`, `verified`, `failed`}. یک
مستأجر می‌تواند **چند دامنه** داشته باشد؛ `is_primary` دامنهٔ متعارف را
مشخص می‌کند. این، موجودیتِ `Domain` استاندارد Stancl است.

#### Branding (ظاهر سفیدبرچسب)
پیکربندیِ وایت‌لیبلِ هر مستأجر: نام نمایشی اپلیکیشن، لوگو، favicon،
رنگ‌های اصلی/تأکید، تصویر پس‌زمینهٔ صفحهٔ ورود، نام فرستندهٔ ایمیل، و پرچم
`show_powered_by`. **در دیتابیس مرکزی** ذخیره می‌شود تا صفحات
پیش‌از‌ورود بتوانند پیش از boot‌شدن دیتابیس مستأجر، با برندِ درست رندر
شوند. ویرایش آن از درون اپلیکیشن مشتری انجام می‌شود اما نوشتن روی اتصال
مرکزی است. عمقِ وایت‌لیبل با feature flag پلن دروازه‌بندی می‌شود (نگاه
کنید به `Plan`).

#### Plan (پلن)
بستهٔ اشتراک. **هر پلن، هم پیکربندیِ کاملِ ویژگی‌ها و هم اطلاعات مالی را
در خود دارد:** `feature_flags` یک ساختار JSON است که هر ویژگیِ
دروازه‌بندی‌شده را به `true/false` نگاشت می‌کند (مثلاً `gantt`،
`secretariat`، `crm_finance`، `online_meeting`، `guests`، `white_label`،
`custom_domain`)؛ و `price`، `currency`، `billing_cycle`، `user_limit` و
`storage_quota_bytes` بخش مالی/سهمیه‌اند. `tier` یک رتبهٔ عددیِ صعودی
است که **ترتیب پلن‌ها** را تعریف می‌کند و معیارِ مجازبودنِ ارتقا است
([§۳.۵](#۳۵-ماشینهای-حالت)). تعریف پلن **داده است، نه کد** — مدیر سامانه
پلن‌ها را می‌سازد/ویرایش می‌کند بدون انتشار نسخهٔ جدید.

#### Subscription (اشتراک / لایسنس)
نمونهٔ **خریداری‌شده و فعالِ** یک پلن برای یک مستأجر — همان «لایسنس».
`license_key` یک کلید یکتاست. `starts_at`/`expires_at` بازهٔ اعتبار را
تعیین می‌کنند و `status` ∈ {`active`, `expired`, `suspended`,
`cancelled`}. مستأجر در هر زمان یک اشتراکِ فعال دارد؛ تاریخچهٔ اشتراک‌ها
حفظ می‌شود.

#### PlanChange (تغییر پلن)
رکوردِ ممیزیِ هر تغییر پلن. `change_type` ∈ {`initial`, `upgrade`,
`renewal`}. **`downgrade` وجود ندارد** — تنزل پلن مجاز نیست (نگاه کنید به
قاعدهٔ ارتقای یک‌طرفه در [§۳.۵](#۳۵-ماشینهای-حالت)).

#### Invoice / Payment (فاکتور / پرداخت)
`Invoice.status` ∈ {`draft`, `issued`, `paid`, `overdue`, `void`}. هر
`Payment` به یک فاکتور وصل است؛ `method` ∈ {`gateway`, `card_transfer`,
`manual`}. پرداخت‌های جزئی با چند `Payment` ذیل یک `Invoice` ممکن‌اند.

#### SystemAdmin / SupportTicket / PlatformAuditLog
`SystemAdmin.role` ∈ {`super_admin`, `support`, `billing`, `read_only`}.
`SupportTicket` صفِ پشتیبانی است (`status` ∈ {`open`, `pending`,
`closed`}، `priority` ∈ {`low`, `normal`, `high`})؛ `SupportMessage` رشتهٔ
گفت‌وگوی تیکت است و `author_type` ∈ {`tenant_user`, `system_admin`}.
`PlatformAuditLog` هر دسترسیِ اپراتور به دادهٔ مشتری و هر Impersonation را
با شناسهٔ اپراتور، مستأجر هدف، اقدام و دلیل ثبت می‌کند.

### ۳.۴.۲ موجودیت‌های مستأجر

#### WorkspaceProfile (مشخصات میزکار)
رکوردِ **تک‌نمونه‌ای** درون هر دیتابیس مستأجر که تنظیمات سطح‌سازمانِ
کسب‌وکار را نگه می‌دارد: نام نمایشی، `owner_user_id` (مالکِ قابل‌انتقال)،
پیش‌فرض پس‌زمینه، و یک `settings` JSON برای پیکربندیِ شش‌بخشیِ تنظیمات
میزکار. آنچه مرزِ مستأجری/چرخهٔ عمر است در `Tenant` مرکزی است؛ آنچه
دادهٔ کسب‌وکار است این‌جاست.

#### User (کاربر)
کارمندِ درونِ یک مستأجر. **کاربران سراسری نیستند** — هر کاربر فقط در
دیتابیس یک مستأجر وجود دارد. `mobile` درون همان دیتابیس یکتاست. موجودیت
`Membership` قدیمی **حذف شده** و فیلدهایش روی `User` آمده‌اند: `role` ∈
{`owner`, `admin`, `member`, `guest`}، `position_id`، `activity_hidden`
(پنهان‌بودن فعالیت در مانیتورینگ)، و `status` ∈ {`active`, `removed`}.
عضوِ «حذف‌شده» با `status = removed` می‌ماند تا مشارکت‌های گذشته‌اش حفظ
شوند و بازیابی ممکن باشد.

#### PermissionGrant (اعطای مجوز ریز)
مجوزهای ریزدانه که اکنون مستقیماً به `user_id` وصل‌اند (نه به
`Membership`). کاتالوگ کلیدها در
[نقش‌ها و دسترسی‌ها](./06-roles-and-permissions.md).

#### Invitation / Session / UserSubstitution
`Invitation.type` ∈ {`member`, `guest`}، `status` ∈ {`pending`,
`accepted`, `revoked`, `expired`}. `Session` هم نشست‌های فعال و هم سابقهٔ
ورود (موفق/ناموفق با `was_successful`) را نگه می‌دارد. `UserSubstitution`
عملیاتِ جانشینی (`F-WS-9`) را ثبت می‌کند؛ `scopes` JSON تعیین می‌کند کدام
دامنه‌ها (وظایف/پروژه‌ها، گروه‌های چت، پرونده‌های مشتری) منتقل شده‌اند —
دسترسیِ فقط‌خواندنیِ گانت و فقط‌مانیتورینگِ پروژه عمداً منتقل نمی‌شوند.

#### Conversation (گفتگو) — موجودیت پایهٔ مشترک
انتزاعِ پایه برای **همهٔ ظرف‌های گفتگو**. `type` ∈ {`direct`, `group`,
`channel`, `project_group`, `customer_group`, `assistant`}. گروه پروژه و
گروه پروندهٔ مشتری، تخصصِ همان `Conversation`اند (با `project_id` یا
`customer_file_id` پرشده) — بنابراین موتور پیام، فیلتر، رسید خواندن و
نظرسنجی یک‌بار نوشته و همه‌جا استفاده می‌شود. پین‌کردن گفتگو **per-user**
است و با موجودیت `Pin` مدل می‌شود، نه با ستون روی `Conversation`.

#### Message (پیام)
`type` ∈ {`text`, `image`, `video`, `file`, `voice`, `emoji`, `poll`,
`system`}. `reply_to_id` خود-ارجاع است. ویرایش/حذف توسط نویسنده فقط تا
نبودِ هیچ `ReadReceipt` مجاز است؛ پس از دیده‌شدن، فقط مدیر میزکار
می‌تواند یکی‌یکی حذف کند.

#### Project (پروژه)
`type` ∈ {`simple`, `advanced`}، `status` ∈ {`active`, `archived`}.
`advanced_settings` یک JSON است که سوییچ‌های نسخهٔ پیشرفته را نگه می‌دارد
(محدودیت ساخت/ویرایش وظیفه، فعال‌بودن سررسید/وزن/پیشرفت وزنی، فعال‌بودن
ماژول‌ها). گروه‌بندی پروژه **چند‌به‌چند** است: یک پروژه می‌تواند در چند
`ProjectGroupCategory` باشد — از طریق پیوندِ `ProjectGroupAssignment`.

#### Task (وظیفه) — موجودیت مرکزی
`state` ∈ {`unassigned`, `active`, `awaiting_approval`, `completed`,
`deleted`}. هر وظیفه به **دقیقاً یک پروژه** تعلق دارد (`project_id`).
`is_template = true` یعنی این رکورد یک الگوست. `weight` فقط وقتی معنادار
است که در `advanced_settings` پروژه فعال باشد. `TaskAssignee.role` ∈
{`assignee`, `approver`} — انجام‌دهنده و تأییدکننده در یک جدول پیوندی.
`TaskVisit` ثبت می‌کند چه کسی و چه زمانی وظیفه را دیده (`F-TASK-16`).

#### TaskDependency (وابستگی وظیفه)
گرافِ جهت‌دارِ N:M روی `Task` (پیش‌نیاز → وابسته). `is_valid` مشتق است:
اگر بازه‌های زمانی هم‌پوشانی داشته باشند `false` (پیکان قرمز).

#### MeetingMinute (صورتجلسه)
`type` ∈ {`simple`, `advanced`}. `state` برای پیشرفته ∈ {`draft`,
`in_session`, `signing`, `operational`}؛ ساده عملاً تک‌حالته است.
صورتجلسه فقط درون پروژه یا پروندهٔ مشتری ساخته می‌شود (`project_id` یا
`customer_file_id`). موجودیت‌های پشتیبان: `MeetingAgendaItem` (دستور
جلسه)، `MeetingParticipant` (اعضای داخلی و شرکت‌کنندگان خارجی با
`external_name`/`external_phone` و `role` ∈ {`expert`, `chair`,
`secretary`, `observer`, `attendee`} — حضوروغیاب با `attendance_status`
و امضا با `signed_at` در همین جدولِ واسط یکپارچه شده‌اند) و
`MeetingReport` (گزارش‌ها). سابقهٔ ویرایشِ صورتجلسه از طریقِ جدولِ
چندریختیِ `activity_logs` نگه‌داری می‌شود. هر `MeetingResolution` یک
`Task` تولید می‌کند (۱:۱ اختیاری).

#### Letter (نامه) و دبیرخانه
پرچم‌های چرخهٔ عمر متعامدند (`replied`/`forwarded`/`archived` و ثبتِ
دبیرخانه). `LetterRecipient.kind` گیرندهٔ اصلی/رونوشت را تفکیک می‌کند.
`Paraph.kind` ∈ {`reply`, `number_registration`}. `LetterRegistry`
ثبتِ دبیرخانه است و به یک `RegistrySeries` وصل می‌شود —
**`RegistrySeries`** چند سریِ شماره‌گذاری را پشتیبانی می‌کند
(`prefix`/`suffix`/`next_number`)؛ شماره‌های **صادره** درون یک سری یکتا
هستند، شماره‌های **وارده** می‌توانند تکراری باشند. `LetterCustomerLink`
اتصالِ چند‌به‌چندِ نامه به پروندهٔ مشتری است.

#### SalesOpportunity / FinancialDocument
`SalesOpportunity.weighted_value` مشتق است: `value × probability ÷ 100`.
`FinancialDocument.settlement_status` ∈ {`definite`, `probable`,
`overdue`}؛ `instrument_type` ∈ {`cash`, `cheque`, `probable`,
`cancellation`}؛ `direction` ∈ {`inbound`, `outbound`}.

#### Note (یادداشت)
`state` ∈ {`active`, `archived`, `deleted`}. **کاملاً خصوصی** است: فقط
`owner_id` آن را می‌بیند. حذف‌شده‌ها ۳۰ روز پس از حذف، با یک کارِ
زمان‌بندی‌شده پاک می‌شوند. برچسب‌های یادداشت per-user‌اند (نگاه کنید به
`Label`).

#### ImportJob / PresenceLog
`ImportJob` یک کارِ ورود داده را دنبال می‌کند: `type` ∈ {`trello`,
`excel_tasks`, `csv_tasks`, `excel_customers`}، `status` ∈ {`pending`,
`processing`, `completed`, `failed`}، نگاشتِ ستون‌ها (`mapping` JSON)،
شمارش سطرهای موفق و خطادار. `PresenceLog` سابقهٔ حضور آنلاینِ هر کاربر را
برای مانیتورینگ اعضا نگه می‌دارد.

## ۳.۵ ماشین‌های حالت

### مستأجر (Tenant)

```mermaid
stateDiagram-v2
    [*] --> Provisioning: ساخت اکانت توسط اپراتور
    Provisioning --> Active: ساخت DB + مهاجرت + seed مالک
    Active --> Suspended: تعلیق (معوقه/تخلف)
    Suspended --> Active: فعال‌سازی مجدد
    Active --> Deactivated: حذف نرم
    Suspended --> Deactivated: حذف نرم
    Deactivated --> Active: بازیابی در دورهٔ نگه‌داری
    Deactivated --> [*]: حذف دائمی DB پس از دورهٔ نگه‌داری
```

### اشتراک و پلن — ارتقای یک‌طرفه

```mermaid
stateDiagram-v2
    [*] --> Active: خرید/تخصیص پلن اولیه
    Active --> Active: ارتقا (پلن با tier بالاتر)
    Active --> Expired: پایان تاریخ اعتبار
    Expired --> Active: تمدید
    Active --> Suspended: عدم پرداخت
    Suspended --> Active: تسویه
    Active --> Cancelled: لغو
```

> **قاعدهٔ ارتقای یک‌طرفه:** تغییر پلن فقط به پلنی با `tier` **بزرگ‌تر یا
> مساوی** مجاز است. **تنزل (downgrade) مجاز نیست**، چون پلنِ پایین‌تر
> سقفِ کاربر/سهمیهٔ ذخیره‌سازیِ کمتر و feature flagهای محدودتر دارد و
> ممکن است به از‌دست‌رفتنِ داده یا قفل‌شدنِ دادهٔ ویژگی‌های غیرفعال‌شده
> منجر شود. `change_type` در `PlanChange` هرگز `downgrade` نمی‌گیرد.

### دامنه (Domain)

```mermaid
stateDiagram-v2
    [*] --> Verified: زیردامنهٔ ما (خودکار)
    [*] --> Pending: افزودن دامنهٔ سفارشی
    Pending --> Verified: تأیید DNS + صدور SSL
    Pending --> Failed: شکست تأیید
    Failed --> Pending: تلاش مجدد
```

### وظیفه (Task)

```mermaid
stateDiagram-v2
    [*] --> Unassigned: ساخت بدون انجام‌دهنده
    [*] --> Active: ساخت با انجام‌دهنده
    Unassigned --> Active: تخصیص انجام‌دهنده
    Active --> AwaitingApproval: انجام‌دهنده تیک می‌زند (وظیفهٔ دارای تأییدکننده)
    Active --> Completed: تکمیل (بدون تأییدکننده)
    AwaitingApproval --> Completed: تأییدکننده تأیید می‌کند
    AwaitingApproval --> Active: تأییدکننده رد می‌کند
    Completed --> Active: بازگردانی توسط مدیر
    Active --> Deleted: حذف
    Completed --> Deleted: حذف
    Deleted --> Active: بازیابی
    Completed --> [*]
```

> «دارای تأخیر» یک پرچمِ مشتق روی `Active` است (بیش از ۲۴ ساعت گذشته از
> سررسید/یادآوری)، نه یک حالت جداگانه.

### صورتجلسهٔ پیشرفته

```mermaid
stateDiagram-v2
    [*] --> Draft: ساخت پیش‌نویس
    Draft --> Draft: ارسال دعوت پیامکی
    Draft --> InSession: رسیدن زمان شروع (خودکار)
    InSession --> Signing: ارسال برای امضا (قفل ویرایش)
    Signing --> Operational: امضای «نصف به‌علاوهٔ یک»
    Operational --> [*]
```

### نامه، نظرسنجی، یادداشت، پروژه

- **نامه:** `Composed → Sent → (Read به‌ازای هر گیرنده)`؛ پرچم‌های
  `Replied`، `Forwarded`، `Registered`، `Archived` متعامد و مستقل‌اند.
- **نظرسنجی:** `Draft → Started → Ended`.
- **یادداشت:** `Active ⇄ Archived`، `Active ⇄ Deleted`؛ هر دو قابل
  بازیابی به `Active`.
- **سند مالی:** `Probable → Definite`، با `Cancellation` به‌عنوان حالت
  خنثی‌کننده و `Overdue` برای محتملِ تاریخ‌گذشته.
- **پروژه:** `Active → Archived → Active` (بازیابی توسط مالک)؛ محور نوع:
  `Simple → Advanced` (یک‌طرفه).

## ۳.۶ دغدغه‌های عرضی

### برچسب (Label) — چندریختی
`Label` با رابطهٔ **polymorphic** به `Task`، `Letter`، `Note`،
`CustomerFile`، `MeetingMinute` و … متصل می‌شود. CRM **سه فضای‌نام برچسب
جداگانه** دارد (پرونده، فرصت فروش، سند مالی) — با ستون `scope` روی
`Label` مدل می‌شود. برچسب‌های یادداشت **per-user**‌اند (چون یادداشت خصوصی
است)؛ سایر برچسب‌ها سراسرِ مستأجر هستند.

### ضمیمه (Attachment) و سهمیهٔ ذخیره‌سازی
`Attachment` چندریختی (`attachable_type`, `attachable_id`) به پیام،
وظیفه، نامه، یادداشت، گزارش و … متصل می‌شود. فایل‌ها در Object Storage
ذخیره می‌شوند، نه در دیتابیس. **پیش از پذیرشِ هر آپلود**، مجموع حجمِ
مصرفیِ مستأجر در برابر `tenant.plan.storage_quota_bytes` بررسی می‌شود؛
پس از آپلود/حذف، شمارندهٔ `storage_used_bytes` روی رکوردِ مرکزیِ `Tenant`
با رویداد به‌روز می‌شود.

### پین (Pin) — چندریختی و per-user
`Pin` (`user_id`, `pinnable_type`, `pinnable_id`) پین‌کردنِ پروژه،
گفتگو و پروندهٔ مشتری را مدل می‌کند. **هر کاربر حداکثر ۳ پین به‌ازای هر
نوع** دارد — این محدودیت در لایهٔ Service اعمال می‌شود.

### حذف‌نرم و بازیابی
الگوی تکرارشونده؛ در Laravel با `SoftDeletes` (`deleted_at`). «آرشیو» در
مقابل «حذف» دو حالت متمایزند — بنابراین یک ستون `state`/`status` جدا از
`deleted_at` لازم است.

### Mention، Notification، Bookmark — چندریختی
`Mention`، `Bookmark` و `Notification` همگی به اهداف چندریختی اشاره
می‌کنند (وظیفه/نامه/پیام). `Bookmark` فهرست «نشان‌شده‌های» داشبورد را
می‌سازد.

### ممیزی — دو لایه
- **`PlatformAuditLog`** (مرکزی) — دسترسی اپراتور به دادهٔ مشتری و
  Impersonation.
- **`ActivityLog`** (مستأجر) — ممیزیِ درون‌سازمانی؛ `TaskHistory` و
  `MeetingMinuteHistory` نمونه‌های تخصصی‌اند. توصیه: یک جدول
  `activity_log` عمومی در هر دیتابیس مستأجر.

## ۳.۷ الگوریتم پیشرفت وزنی پروژه

این مهم‌ترین الگوریتم محصول است (از سند «محاسبهٔ درصد پیشرفت پروژه بر
اساس وزن وظایف»).

**فعال‌سازی:** در تنظیمات پیشرفتهٔ پروژه، هر دو گزینه باید روشن باشند:
«وظایف دارای وزن هستند» و «نمایش پیشرفت بر مبنای وزن».

**فرمول:**

۱. وزن کل همهٔ وظایف پروژه: `W_total = Σ weight(taskᵢ)`.
۲. درصد تأثیر هر وظیفه: `influence(taskᵢ) = weight(taskᵢ) ÷ W_total × ۱۰۰`.
۳. پیشرفت پروژه = جمع تأثیر وظایف تکمیل‌شده + سهم جزئی وظایف درحال‌انجام.

**مثال کارشده:** ۱۰ وظیفه با وزن‌های: وظیفهٔ۱=۳۰، وظیفهٔ۲=۱۰، وظیفهٔ۳=۳،
وظایف ۴ تا ۱۰ هرکدام=۱.
- `W_total = ۳۰ + ۱۰ + ۳ + (۷ × ۱) = ۵۰`.
- تأثیر وظیفهٔ۱ = ۳۰/۵۰ = **۶۰٪**؛ وظیفهٔ۲ = **۲۰٪**؛ وظیفهٔ۳ = **۶٪**؛
  وظایف ۴ تا ۱۰ روی‌هم = **۱۴٪**.
- تکمیل تنها وظیفهٔ۱ ⟵ نمودار پیشرفت پروژه به **۶۰٪** می‌رسد.

**حالت‌های جزئی:**
- **وظیفهٔ درحال‌انجام:** سهم به‌صورت خطی با درصد پیشرفت خودِ وظیفه مقیاس
  می‌شود. اگر وظیفهٔ۱ (تأثیر ۶۰٪) در پیشرفت ۵۰٪ باشد، سهمش
  `۶۰٪ × ۵۰٪ = ۳۰٪` است؛ بخش مربوطه از نمودار هاشورخورده رسم می‌شود.
- **وظیفهٔ نیمه‌انجام/نیمه‌معوق:** بخش انجام‌شده عادی، بخش باقی‌مانده و
  معوق قرمز رسم می‌شود؛ اما تأثیر کلِ وظیفه همان عدد کاملش می‌ماند.

> توصیهٔ پیاده‌سازی: این محاسبه را در بک‌اند (یک Service) انجام دهید و
> نتیجه را cache کنید؛ با هر تغییر در تعداد یا وزن یا پیشرفت وظیفه،
> cache باطل و دوباره محاسبه شود (از طریق رویداد/صف).

## ۳.۸ نگاشت به Laravel و Stancl

| مفهوم دامنه | عنصر Laravel |
|-------------|---------------|
| موجودیت مرکزی | مدل Eloquent روی **اتصال مرکزی** + مهاجرت در `database/migrations` |
| موجودیت مستأجر | مدل Eloquent روی **اتصال مستأجر** + مهاجرت در `database/migrations/tenant` |
| مستأجر و دامنه | مدل‌های `Tenant` و `Domain` از پکیج **`stancl/tenancy`** |
| تشخیص مستأجر | Middleware شناساییِ دامنه (`InitializeTenancyByDomain`) |
| سوییچ دیتابیس | bootstrapper اتصالِ دیتابیسِ Stancl — اتصال پیش‌فرض به DB مستأجر سوییچ می‌شود |
| ایزولاسیون | **مرزِ دیتابیس** — دیگر `workspace_id`، Trait `BelongsToWorkspace` یا Global Scope وجود ندارد |
| Provisioning | رویداد `TenantCreated` → ساخت DB + اجرای مهاجرت‌های مستأجر + seed مالک |
| مهاجرت | مهاجرت‌های مستأجر روی **همهٔ** DBها اجرا می‌شوند (`tenants:migrate`) |
| حذف‌نرم | Trait `SoftDeletes` |
| رابطهٔ چندریختی | `morphToMany` / `morphMany` (Label، Attachment، Pin، Mention) |
| ماشین حالت | ستون `state` + `spatie/laravel-model-states` |
| ممیزی | `spatie/laravel-activitylog` (در هر DB مستأجر) + `PlatformAuditLog` مرکزی |
| مجوزها | `spatie/laravel-permission` درون هر DB مستأجر — **بدون نیاز به اسکوپ تیمی**، چون هر DB یک میزکار است |
| feature flags پلن | accessor روی `Tenant` که `plan.feature_flags` را می‌خواند؛ Middleware `feature:*` |
| سهمیهٔ ذخیره‌سازی | بررسی پیش از آپلود در برابر `plan.storage_quota_bytes`؛ هم‌گام‌سازی شمارنده با رویداد |
| type فرانت‌اند | تولید TypeScript از مدل‌ها/Resourceها ([معماری §۴.۶](./04-architecture.md#۴۶-قرارداد-فرانت-بک)) |

«فرانت بر اساس مدل‌های Laravel» با این مسیر محقق می‌شود: مدل‌های Eloquent
منبع حقیقت‌اند ← API Resourceها شکل خروجی را تعریف می‌کنند ← typeهای
TypeScript به‌صورت خودکار از آن‌ها تولید می‌شوند.

## ۳.۹ پوشش نیازمندی‌ها (Traceability)

این جدول تأیید می‌کند که مدل دامنه، **همهٔ** ماژول‌های
[نیازمندی‌های عملکردی](./02-functional-requirements.md) را پوشش می‌دهد.

| ماژول (نیازمندی) | موجودیت‌های پوشش‌دهنده |
|------------------|------------------------|
| پنل مدیر سامانه (F-SA) | Tenant، Domain، Branding، Plan، Subscription، PlanChange، Invoice، Payment، SystemAdmin، SupportTicket، PlatformAuditLog |
| احراز هویت (F-AUTH) | User، Invitation، Session؛ کدهای OTP در cache |
| میزکار (F-WS) | Tenant، WorkspaceProfile، User، OrganizationalPosition، Invitation، PermissionGrant، UserSubstitution |
| پروفایل (F-PROF) | User، Session |
| داشبورد (F-DASH) | Bookmark، Notification، Mention (تجمیع از سایر موجودیت‌ها) |
| چت (F-CHAT) | Conversation، ConversationMember، Message، ReadReceipt، Pin، Mention |
| پروژه (F-PROJ) | Project، ProjectMember، ProjectGroupCategory، ProjectGroupAssignment، Board، BoardColumn، Pin، ChangeHistory |
| وظیفه (F-TASK) | Task، TaskAssignee، ChecklistItem، RecurrenceRule، TaskReport، TaskHistory، TaskVisit |
| گانت (F-GANTT) | GanttChart، Phase، TaskDependency |
| جلسه و صورتجلسه (F-MEET) | OnlineMeeting، OnlineMeetingParticipant، MeetingMinute، MeetingAgendaItem، MeetingResolution، MeetingParticipant (حضوروغیاب + امضا)، MeetingReport |
| نامه (F-LET) | Letter، LetterRecipient، Paraph، LetterRegistry، RegistrySeries، LetterCustomerLink |
| یادداشت (F-NOTE) | Note، NoteChecklistItem، Label (per-user) |
| CRM (F-CRM) | CustomerFile، PhoneNumber، Representative، CallReport، SalesOpportunity، FinancialDocument، Conversation (`customer_group`) |
| نظرسنجی (F-POLL) | Poll، PollQuestion، PollOption، Vote |
| ورود داده (F-IMP) | ImportJob |
| مانیتورینگ (F-MON) | PresenceLog + تجمیع‌های فقط‌خواندنی از سایر موجودیت‌ها |
| دستیار و اعلان (F-ASST/F-NOTIF) | Conversation (`assistant`)، Notification، Mention، PresenceLog |
| عرضی (F-X) | Label، Attachment، Pin، Bookmark، ActivityLog |

## ۳.۱۰ روابط، جدول‌های Pivot و پیاده‌سازی لاراول

این مدل اکنون به‌صورتِ یک اپلیکیشنِ لاراول ۱۳ پیاده‌سازی شده است.

### ساختار کد

| مسیر | محتوا |
|------|-------|
| `database/migrations/` | ۱۰ مهاجرتِ پایگاه‌دادهٔ مرکزی |
| `database/migrations/tenant/` | ۱۰ مهاجرتِ ماژولیِ پایگاه‌دادهٔ مستأجر |
| `app/Models/Central/` | ۱۲ مدلِ Eloquent مرکزی |
| `app/Models/Tenant/` | ۴۸ مدلِ Eloquent مستأجر |
| `app/Models/Concerns/` | ۶ تریتِ چندریختیِ مشترک |

همهٔ مهاجرت‌ها روی هر جدول و ستون **کامنت فارسی** دارند و هر کلیدِ خارجی
مستندسازی شده است. صحتِ هر ۲۰ مهاجرت با اجرای واقعی روی SQLite تأیید شده.

### روابط بین مدل‌ها

هر مدل، روابطِ خود را به‌صورتِ متدهای Eloquent تعریف می‌کند
(`belongsTo`، `hasMany`، `hasOne`، `belongsToMany`، `morphTo`،
`morphMany`، `morphToMany`). نمونه‌های محوری:

- **Project** → `hasMany(Task)`، `hasMany(Phase)`، `hasOne(Board)`،
  `hasOne(GanttChart)`، `hasOne(Conversation)`، `belongsToMany(User)`،
  `belongsToMany(ProjectGroupCategory)`.
- **Task** → `belongsTo(Project/BoardColumn/Phase)`،
  `belongsToMany(User)` (انجام‌دهندگان)، `hasMany(ChecklistItem/TaskReport)`،
  `hasOne(RecurrenceRule)`، و گرافِ خودارجاعِ پیش‌نیاز/وابسته.
- **Conversation** → `hasMany(Message)`، `belongsToMany(User)`،
  `belongsTo(Project/CustomerFile)`.

### جدول‌های Pivot (۱۷ جدول واسط)

| جدول واسط | بین | فیلدهای افزوده |
|-----------|-----|-----------------|
| `conversation_members` | User ↔ Conversation | role، notifications_enabled، last_read_message_id |
| `message_read_receipts` | User ↔ Message | read_at |
| `poll_votes` | User ↔ PollOption | poll_question_id، voted_at |
| `project_members` | User ↔ Project | role، gantt_readonly، monitoring_only، **last_visited_at** |
| `project_group_assignments` | Project ↔ ProjectGroupCategory | — |
| `task_assignees` | User ↔ Task | role (assignee/approver)، completed_at |
| `task_dependencies` | Task ↔ Task (خودارجاع) | is_valid |
| `task_visits` | User ↔ Task | first/last_visited_at، visit_count |
| `letter_recipients` | User ↔ Letter | kind (to/cc)، read_at |
| `letter_customer_links` | Letter ↔ CustomerFile | linked_by_user_id |
| `customer_file_members` | User ↔ CustomerFile | role |
| `meeting_participants` | User ↔ MeetingMinute | role، attendance_status، signed_at |
| `online_meeting_participants` | User ↔ OnlineMeeting | joined_at، left_at |
| `labelables` | Label ↔ * (چندریختی) | — |
| `mentions` | User ↔ * (چندریختی) | seen_at |
| `bookmarks` | User ↔ * (چندریختی) | — |
| `pins` | User ↔ * (چندریختی) | position |

### روابط چندریختی و آینده‌نگری

شش دغدغهٔ عرضی به‌صورتِ **چندریختی** پیاده شده‌اند و هرکدام یک **تریتِ
مشترک** در `app/Models/Concerns/` دارند: `HasLabels`، `HasAttachments`،
`HasActivityLogs`، `HasMentions`، `Pinnable`، `Bookmarkable`. افزودنِ یک
ماژولِ جدید در آینده تنها نیازمندِ استفاده از تریتِ مربوط روی مدلِ آن است
— **بدونِ هیچ مهاجرتِ اسکیمـا**. سایر تصمیم‌های آینده‌نگر: ستون‌های JSON
(`advanced_settings`، `feature_flags`، `settings`)، شمارنده‌های کش‌شدهٔ
مشتق (`progress_percent`، `visit_count`)، و کلیدِ خارجیِ `boards.project_id`
که ساختار را برای چند بُرد در آینده آماده نگه می‌دارد.

## ۳.۱۱ پرسش‌های باز

موارد زیر باید با مالک محصول روشن شوند:

۱. آیا ثبت‌نام سلف‌سرویس (علاوه بر provisioning توسط اپراتور) پشتیبانی
   شود؟ اگر بله، جریانِ خودکارِ ساخت `Tenant` + `Domain` لازم است.
۲. نگاشت دقیق هر feature flag به سطوح پلن (پایه/تجاری/پیشرفته).
۳. آیا صدور SSL برای دامنهٔ سفارشی خودکار است (مثلاً Let's Encrypt) یا
   دستی توسط اپراتور؟
۴. عمقِ وایت‌لیبل: آیا فقط لوگو/رنگ، یا شامل دامنهٔ ایمیل، قالب‌های
   پیامک و حذف کاملِ برندِ ما هم می‌شود؟ کدام بخش پشت کدام پلن است؟
۵. سیاستِ دادهٔ مستأجرهای `deactivated`: طول دورهٔ نگه‌داری پیش از حذف
   دائمی DB، و سازوکار خروجی‌گرفتنِ داده توسط مشتری.
۶. هنگام ارتقای پلن، رفتارِ دادهٔ ویژگی‌هایی که قبلاً نبوده‌اند چیست؟
   (احتمالاً فقط فعال‌سازی است و مشکلی ندارد، چون ارتقا یک‌طرفه است.)
۷. تأخیرِ مجازِ هم‌گام‌سازیِ شمارنده‌های denormalized (`storage_used`،
   `user_count`) روی رکورد مرکزیِ `Tenant`.
۸. رفتار دقیق سهمیهٔ ذخیره‌سازی هنگام پر شدن (مسدودسازی نرم یا سخت).
۹. آیا یک وظیفهٔ کپی‌شده پیوندِ ماندگار با منبعش دارد؟
