# ۳. مدل دامنه و داده

این سند، موجودیت‌های دامنه، روابط، ماشین‌های حالت و الگوریتم‌های کلیدی را
تعریف می‌کند. این مدل **استنتاج‌شده** از مقالات راهنمای کاربر است؛ نام
فیلدها و کاردینالیتی‌ها استدلال مهندسی‌اند و باید پیش از پیاده‌سازی
اعتبارسنجی شوند.

نمودارها به انگلیسی (شناسه‌های ASCII) رسم شده‌اند تا در Mermaid درست رندر
شوند؛ متن توضیحی فارسی است. این موجودیت‌ها مستقیماً به **مدل‌های Eloquent
و مهاجرت‌های Laravel** نگاشت می‌شوند ([§۳.۸](#۳۸-نگاشت-به-laravel)).

## ۳.۱ زمینه‌های محدود (Bounded Contexts)

دامنه به زمینه‌های زیر تقسیم می‌شود. این تقسیم‌بندی، مرزِ ماژول‌های
بک‌اند را هم تعیین می‌کند ([معماری](./04-architecture.md)).

| زمینه | موجودیت‌های اصلی |
|-------|-------------------|
| **پلتفرم و اشتراک** | Plan، Subscription، Invoice، Payment، SystemAdmin |
| **هویت و مستأجری** | User، Workspace، Membership، OrganizationalPosition، Invitation، Session، PermissionGrant |
| **گفتگو (مشترک)** | Conversation، ConversationMember، Message، ReadReceipt، Poll، PollQuestion، PollOption، Vote |
| **پروژه** | Project، ProjectMember، ProjectGroupCategory، Board، BoardColumn، Phase، GanttChart، TaskDependency |
| **وظیفه** | Task، TaskAssignee، ChecklistItem، TaskTemplate، RecurrenceRule، TaskHistory، TaskReport |
| **جلسه** | OnlineMeeting، MeetingMinute، MeetingResolution، MeetingAttendance، MeetingParticipant |
| **نامه** | Letter، LetterRecipient، Paraph، LetterRegistry |
| **یادداشت** | Note، NoteChecklistItem |
| **CRM** | CustomerFile، PhoneNumber، Representative، CallReport، SalesOpportunity، FinancialDocument |
| **عرضی** | Label، Attachment، Mention، Notification، Bookmark، ActivityLog، ChangeHistory |

## ۳.۲ مدل دادهٔ چندمستأجری (Multi-Tenancy)

این تصمیمِ معماریِ بنیادین است:

- **یک پایگاه‌دادهٔ مشترک، شِمای مشترک.** همهٔ مستأجرها در یک دیتابیس‌اند.
- هر جدولِ متعلق به یک میزکار، یک ستون **`workspace_id`** دارد.
- یک **Global Scope** در Laravel، همهٔ کوئری‌ها را خودکار به میزکار فعالِ
  درخواست محدود می‌کند.
- **مدیر سامانه از این Scope عبور می‌کند** — تنها نقشی که می‌تواند دادهٔ
  چند میزکار را ببیند (دلیلِ انتخاب «یک دیتابیس» به‌جای «دیتابیس‌به‌ازای‌
  مشتری»: پنل مدیر سامانه باید همهٔ مشتریان را ببیند).
- موجودیت‌های سراسری (`User`، `Plan`، `SystemAdmin`) ستون `workspace_id`
  ندارند.
- `Note` با وجود داشتن `workspace_id`، با اسکوپ سخت‌گیرانه‌تری (فقط مالک)
  محدود می‌شود — نگاه کنید به [§۳.۶](#۳۶-دغدغههای-عرضی).

> دلیل عبور `User` از مرز مستأجری: یک کاربر (با شمارهٔ موبایل یکتا)
> می‌تواند عضو چند میزکار باشد. ارتباط کاربر↔میزکار از طریق `Membership`
> برقرار می‌شود.

## ۳.۳ نمودار ERD

به‌دلیل اندازه، ERD به چند زمینه تقسیم شده است.

### ۳.۳.۱ هویت، مستأجری و اشتراک

```mermaid
erDiagram
    SystemAdmin {
        bigint id PK
        string name
        string email
        string role
    }
    Plan {
        bigint id PK
        string name
        decimal price
        int user_limit
        bigint storage_quota_bytes
        json feature_flags
    }
    Workspace {
        bigint id PK
        string name
        bigint owner_user_id FK
        bigint plan_id FK
        string status
        bigint storage_used_bytes
    }
    Subscription {
        bigint id PK
        bigint workspace_id FK
        bigint plan_id FK
        date starts_at
        date expires_at
        string status
    }
    Invoice {
        bigint id PK
        bigint workspace_id FK
        decimal amount
        string status
    }
    User {
        bigint id PK
        string mobile UK
        string first_name
        string last_name
        string password_hash
        bool two_factor_enabled
        date birthday
    }
    Membership {
        bigint id PK
        bigint workspace_id FK
        bigint user_id FK
        string role
        bigint position_id FK
        string status
        bool activity_hidden
    }
    OrganizationalPosition {
        bigint id PK
        bigint workspace_id FK
        string title
    }
    Invitation {
        bigint id PK
        bigint workspace_id FK
        string mobile
        string type
        string status
    }
    PermissionGrant {
        bigint id PK
        bigint membership_id FK
        string permission_key
    }
    Session {
        bigint id PK
        bigint user_id FK
        string device
        datetime last_active_at
    }

    Plan ||--o{ Workspace : "تخصیص دارد"
    Plan ||--o{ Subscription : "دارد"
    Workspace ||--o{ Subscription : "دارد"
    Workspace ||--o{ Invoice : "دارد"
    Workspace ||--o{ Membership : "شامل"
    Workspace ||--o{ OrganizationalPosition : "تعریف می‌کند"
    Workspace ||--o{ Invitation : "صادر می‌کند"
    User ||--o{ Membership : "عضویت دارد"
    User ||--o{ Session : "نشست دارد"
    User ||--o{ Workspace : "مالک است"
    Membership ||--o{ PermissionGrant : "دارد"
    OrganizationalPosition ||--o{ Membership : "تخصیص‌یافته به"
```

### ۳.۳.۲ گفتگو و نظرسنجی

```mermaid
erDiagram
    Conversation {
        bigint id PK
        bigint workspace_id FK
        string type
        string title
        string icon
        bigint creator_id FK
        bool pinned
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

### ۳.۳.۳ پروژه و وظیفه

```mermaid
erDiagram
    Project {
        bigint id PK
        bigint workspace_id FK
        string title
        string color
        string type
        string status
        json advanced_settings
    }
    ProjectMember {
        bigint id PK
        bigint project_id FK
        bigint user_id FK
        string role
    }
    Board {
        bigint id PK
        bigint project_id FK
    }
    BoardColumn {
        bigint id PK
        bigint board_id FK
        string title
        int order
    }
    Phase {
        bigint id PK
        bigint project_id FK
        string title
        int order
    }
    TaskDependency {
        bigint id PK
        bigint predecessor_id FK
        bigint dependent_id FK
        bool is_valid
    }
    Task {
        bigint id PK
        bigint workspace_id FK
        bigint project_id FK
        bigint creator_id FK
        bigint board_column_id FK
        bigint phase_id FK
        string title
        text description
        string state
        int progress_percent
        decimal weight
        datetime reminder_at
        datetime due_at
        bool is_template
    }
    TaskAssignee {
        bigint id PK
        bigint task_id FK
        bigint user_id FK
        string role
    }
    ChecklistItem {
        bigint id PK
        bigint task_id FK
        string text
        bool is_done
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
    TaskHistory {
        bigint id PK
        bigint task_id FK
        bigint actor_id FK
        string change_type
        json diff
    }

    Project ||--o{ ProjectMember : "اعضا"
    Project ||--|| Board : "بُرد"
    Project ||--o{ Phase : "فازها"
    Project ||--o{ Task : "وظایف"
    Board ||--o{ BoardColumn : "ستون‌ها"
    BoardColumn ||--o{ Task : "شامل"
    Phase ||--o{ Task : "شامل"
    Task ||--o{ TaskAssignee : "انجام‌دهندگان"
    Task ||--o{ ChecklistItem : "چک‌لیست"
    Task ||--o| RecurrenceRule : "تکرار"
    Task ||--o{ TaskReport : "گزارش‌ها"
    Task ||--o{ TaskHistory : "سابقه"
    Task ||--o{ TaskDependency : "وابستگی"
```

### ۳.۳.۴ نامه، جلسه، CRM، یادداشت

```mermaid
erDiagram
    Letter {
        bigint id PK
        bigint workspace_id FK
        bigint author_id FK
        string subject
        text body
        bool archived
        string direction
    }
    LetterRecipient {
        bigint id PK
        bigint letter_id FK
        bigint user_id FK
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
        string direction
        string number
        date registered_at
    }
    MeetingMinute {
        bigint id PK
        bigint project_id FK
        string type
        string state
        datetime held_at
    }
    MeetingResolution {
        bigint id PK
        bigint minute_id FK
        bigint task_id FK
        text text
    }
    CustomerFile {
        bigint id PK
        bigint workspace_id FK
        string customer_name
        string business_name
        bigint conversation_id FK
    }
    CallReport {
        bigint id PK
        bigint customer_file_id FK
        string direction
        text body
    }
    SalesOpportunity {
        bigint id PK
        bigint customer_file_id FK
        decimal value
        int probability
    }
    FinancialDocument {
        bigint id PK
        bigint customer_file_id FK
        decimal amount
        string instrument_type
        string settlement_status
    }
    Note {
        bigint id PK
        bigint workspace_id FK
        bigint owner_id FK
        string title
        string state
    }

    Letter ||--o{ LetterRecipient : "گیرندگان"
    Letter ||--o{ Paraph : "پاراف‌ها"
    Letter ||--o| LetterRegistry : "ثبت دبیرخانه"
    MeetingMinute ||--o{ MeetingResolution : "مصوبات"
    MeetingResolution ||--o| Task : "وظیفهٔ معادل"
    CustomerFile ||--o{ CallReport : "گزارش تماس"
    CustomerFile ||--o{ SalesOpportunity : "فرصت فروش"
    CustomerFile ||--o{ FinancialDocument : "اسناد مالی"
```

## ۳.۴ کاتالوگ موجودیت‌های کلیدی

در ادامه فقط موجودیت‌های با منطق غیربدیهی شرح داده می‌شوند. فیلدهای پایه
در ERD بالا دیده می‌شوند. همهٔ موجودیت‌های متعلق به میزکار `workspace_id`،
`created_at`، `updated_at` و (در صورت نیاز) `deleted_at` دارند.

### Plan (پلن)
بستهٔ اشتراک. `feature_flags` یک ساختار JSON است که هر ویژگیِ
دروازه‌بندی‌شده را به `true/false` نگاشت می‌کند (مثلاً `gantt`،
`secretariat`، `crm_finance`، `online_meeting`، `guests`). تعریف پلن
**داده است، نه کد** — مدیر سامانه پلن‌ها را می‌سازد/ویرایش می‌کند.

### Workspace (میزکار)
مستأجر. `status` ∈ {`active`, `suspended`, `deleted`}. `owner_user_id` به
`User` اشاره می‌کند و قابل انتقال است. `storage_used_bytes` با هر آپلود/
حذف به‌روز می‌شود و در برابر `plan.storage_quota_bytes` بررسی می‌گردد.

### Membership (عضویت)
پیوند N:M میان `User` و `Workspace`. `role` ∈ {`owner`, `admin`,
`member`, `guest`}. `PermissionGrant`های مرتبط، لایهٔ مجوزِ ریز را
می‌سازند. `activity_hidden` تعیین می‌کند فعالیت عضو در مانیتورینگ پنهان
باشد.

### Conversation (گفتگو) — موجودیت پایهٔ مشترک
انتزاعِ پایه برای **همهٔ ظرف‌های گفتگو**. `type` ∈ {`direct`, `group`,
`channel`, `project_group`, `customer_group`, `assistant`}. این تصمیم
مهم است: گروه پروژه و گروه پروندهٔ مشتری، تخصصِ همان `Conversation`اند —
بنابراین موتور پیام، فیلتر، رسید خواندن و نظرسنجی یک‌بار نوشته و همه‌جا
استفاده می‌شود.

### Message (پیام)
`type` ∈ {`text`, `image`, `video`, `file`, `voice`, `emoji`, `poll`,
`system`}. `reply_to_id` خود-ارجاع است. ویرایش/حذف توسط نویسنده فقط تا
نبودِ هیچ `ReadReceipt` مجاز است.

### Task (وظیفه) — موجودیت مرکزی
`state` ∈ {`unassigned`, `active`, `awaiting_approval`, `completed`,
`deleted`}. `is_template = true` یعنی این رکورد یک الگوست (نه یک وظیفهٔ
واقعی). `weight` فقط وقتی معنادار است که در `advanced_settings` پروژه
فعال باشد. `TaskAssignee.role` ∈ {`assignee`, `approver`} — هم
انجام‌دهنده و هم تأییدکننده در یک جدول پیوندی مدل می‌شوند.

### TaskDependency (وابستگی وظیفه)
یک گرافِ جهت‌دارِ N:M روی `Task` (پیش‌نیاز → وابسته). `is_valid` مشتق
است: اگر بازه‌های زمانی هم‌پوشانی داشته باشند `false` (پیکان قرمز).

### MeetingMinute (صورتجلسه)
`type` ∈ {`simple`, `advanced`}. `state` برای پیشرفته ∈ {`draft`,
`in_session`, `signing`, `operational`}. هر `MeetingResolution` یک
`Task` تولید می‌کند (رابطهٔ ۱:۱ اختیاری).

### Letter (نامه)
`direction` فقط وقتی در دبیرخانه ثبت شود مقدار می‌گیرد. پرچم‌های چرخهٔ
عمر متعامدند (پاسخ‌داده/ارجاع‌شده/آرشیو/ثبت‌شده). `Paraph.kind` ∈
{`reply`, `number_registration`}.

### SalesOpportunity / FinancialDocument
`SalesOpportunity.weighted_value` مشتق است: `value × probability ÷ 100`.
`FinancialDocument.settlement_status` ∈ {`definite`, `probable`}؛
`instrument_type` ∈ {`cash`, `cheque`, `probable`, `cancellation`}.

### Note (یادداشت)
`state` ∈ {`active`, `archived`, `deleted`}. خصوصی است: فقط `owner_id`
آن را می‌بیند. حذف‌شده‌ها ۳۰ روز پس از حذف پاک می‌شوند (یک کارِ
زمان‌بندی‌شده).

## ۳.۵ ماشین‌های حالت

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

### نامه، نظرسنجی، یادداشت

- **نامه:** `Composed → Sent → (Read به‌ازای هر گیرنده)`؛ پرچم‌های
  `Replied`، `Forwarded`، `Registered`، `Archived` متعامد و مستقل‌اند.
- **نظرسنجی:** `Draft → Started → Ended`.
- **یادداشت:** `Active ⇄ Archived`، `Active ⇄ Deleted`؛ هر دو قابل
  بازیابی به `Active`.
- **فرصت فروش / سند مالی:** سند مالی `Probable → Definite`، با
  `Cancellation` به‌عنوان حالت خنثی‌کننده.
- **پروژه:** `Active → Archived → Active` (بازیابی توسط مالک)؛ محور نوع:
  `Simple → Advanced` (یک‌طرفه).

## ۳.۶ دغدغه‌های عرضی

### برچسب (Label) — چندریختی
`Label` با یک رابطهٔ **polymorphic** به `Task`، `Letter`، `Note`،
`CustomerFile` و … متصل می‌شود. توجه: CRM **سه فضای‌نام برچسب جداگانه**
دارد (پرونده، فرصت فروش، سند مالی) — با ستون `scope` روی `Label` مدل
می‌شود.

### ضمیمه (Attachment) — چندریختی
`Attachment` (`attachable_type`, `attachable_id`) به پیام، وظیفه، نامه،
یادداشت، گزارش و … متصل می‌شود. هر آپلود، `workspace.storage_used_bytes`
را افزایش می‌دهد.

### حذف‌نرم و بازیابی
الگوی تکرارشونده. در Laravel با `SoftDeletes` (`deleted_at`) پیاده
می‌شود. «آرشیو» در مقابل «حذف» دو حالت متمایزند (یادداشت هر دو را دارد) —
بنابراین یک ستون `state`/`status` جدا از `deleted_at` نیاز است.

### Mention، Notification، Bookmark — چندریختی
`Mention`، `Bookmark` و `Notification` همگی به اهداف چندریختی اشاره
می‌کنند (وظیفه/نامه/پیام). `Bookmark` فهرست «نشان‌شده‌های» داشبورد را
می‌سازد.

### ChangeHistory / ActivityLog
ممیزی. `TaskHistory` نمونهٔ تخصصی است؛ برای تنظیمات پیشرفتهٔ پروژه،
پروندهٔ مشتری و صورتجلسه نیز سابقهٔ نسخه‌دار لازم است. توصیه: یک جدول
`activity_log` عمومی (مثلاً با پکیج `spatie/laravel-activitylog`).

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

## ۳.۸ نگاشت به Laravel

| مفهوم دامنه | عنصر Laravel |
|-------------|---------------|
| موجودیت | مدل Eloquent + مهاجرت |
| `workspace_id` + اسکوپ | Global Scope + Trait `BelongsToWorkspace` |
| حذف‌نرم | Trait `SoftDeletes` |
| رابطهٔ چندریختی (Label/Attachment) | `morphToMany` / `morphMany` |
| ماشین حالت | یک ستون `state` + کلاس State (مثلاً پکیج `spatie/laravel-model-states`) |
| ممیزی | `spatie/laravel-activitylog` |
| مجوزها | `spatie/laravel-permission` (با اسکوپ تیمی برای میزکار) |
| feature flags پلن | accessor روی `Workspace` که `plan.feature_flags` را می‌خواند |
| type فرانت‌اند | تولید TypeScript از مدل‌ها/Resourceها (نگاه کنید به [معماری §۴.۶](./04-architecture.md#۴۶-قرارداد-فرانت-بک)) |

«فرانت بر اساس مدل‌های Laravel» با این مسیر محقق می‌شود: مدل‌های Eloquent
منبع حقیقت‌اند ← API Resourceها شکل خروجی را تعریف می‌کنند ← typeهای
TypeScript به‌صورت خودکار از آن‌ها تولید می‌شوند.

## ۳.۹ پرسش‌های باز

موارد زیر باید با مالک محصول روشن شوند:

۱. آیا ثبت‌نام سلف‌سرویس (علاوه بر provisioning توسط اپراتور) پشتیبانی
   شود؟
۲. نگاشت دقیق هر ویژگی به سطوح پایه/تجاری/پیشرفته.
۳. آیا بازهٔ ۳۰ روزهٔ داشبورد مانیتورینگ قابل‌پیکربندی است؟
۴. مدل دقیق دادهٔ `MeetingMinute` پیشرفته (نقش‌ها، حضوروغیاب، گزارش‌ها).
۵. آیا یک وظیفهٔ کپی‌شده پیوندِ ماندگار با منبعش دارد؟
۶. آیا برچسب‌های یادداشت per-user است یا per-workspace؟
۷. سیاست نگه‌داری دادهٔ میزکارهای حذف‌شده و خروجی‌گرفتن داده توسط مشتری.
۸. رفتار دقیق سهمیهٔ ذخیره‌سازی هنگام پر شدن (مسدودسازی نرم یا سخت).
