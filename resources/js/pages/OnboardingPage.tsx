import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Icon } from '@/components/Icon';
import { faNum } from '@/lib/format';
import '@css/pages/onboarding.css';

/**
 * راهنمای آشنایی اولیه — مطابق design/desktop/onboarding.html
 *
 * مودالی با ۹ گام که ماژول‌های اصلیِ مدیریت پروژه تدبیر را معرفی می‌کند. پس از پایان
 * یا «رد کردن»، نشانگرِ localStorage تنظیم می‌شود و به داشبورد می‌رود.
 */

interface Step {
  title: string;
  icon: 'dashboard' | 'workspace' | 'chat' | 'projects' | 'tasks' | 'letters' | 'notes' | 'crm' | 'monitor';
  description: string;
  features: string[];
}

const STEPS: Step[] = [
  {
    title: 'داشبورد',
    icon: 'dashboard',
    description: 'نمای کلی روزِ کاری شما در یک صفحه — وظایفِ امروز، رویدادهای پیشِ‌رو، اعلان‌ها و دسترسی سریع به همهٔ بخش‌های مدیریت پروژه تدبیر.',
    features: ['خلاصهٔ وظایف و سررسیدهای امروز', 'رویدادها و جلساتِ نزدیک', 'میان‌برِ همهٔ ماژول‌ها'],
  },
  {
    title: 'میزکار',
    icon: 'workspace',
    description: 'میزکار، فضای کاریِ تیم یا شرکتِ شماست. همهٔ پروژه‌ها، اعضا، نامه‌ها و داده‌ها درون میزکار سازمان می‌یابند.',
    features: ['تفکیکِ کاملِ دادهٔ هر سازمان', 'مدیریتِ اعضا و نقش‌ها', 'تنظیماتِ اختصاصیِ تیم'],
  },
  {
    title: 'گفتگو',
    icon: 'chat',
    description: 'گفت‌وگوی بی‌درنگ با هم‌تیمی‌ها — پیامِ مستقیم، گروه‌های پروژه، اشتراکِ فایل، منشن و واکنش.',
    features: ['پیامِ مستقیم و گروهی', 'گروهِ خودکار برای هر پروژه', 'اشتراکِ فایل و منشنِ اعضا'],
  },
  {
    title: 'مدیریت پروژه',
    icon: 'projects',
    description: 'پروژه‌ها را با نمای فهرست، تختهٔ کانبان، تقویم و گانت پیش ببرید و پیشرفت را زنده دنبال کنید.',
    features: ['چهار نما: فهرست، کانبان، تقویم، گانت', 'پیشرفتِ وزنیِ خودکار', 'وابستگی و مسیر بحرانی'],
  },
  {
    title: 'وظایف',
    icon: 'tasks',
    description: 'همهٔ کارهای محول‌شده به شما در یک فهرستِ متمرکز — با اولویت، سررسید، زیر-وظیفه و وزن.',
    features: ['فهرستِ یکپارچهٔ وظایفِ من', 'اولویت، برچسب و وزن', 'زیر-وظیفه و چک‌لیست'],
  },
  {
    title: 'نامه‌ها',
    icon: 'letters',
    description: 'مکاتباتِ رسمیِ سازمان — دبیرخانه، شمارهٔ نامه، گردشِ پاراف، ارجاع و پیگیری.',
    features: ['دبیرخانهٔ وارده و صادره', 'گردشِ پاراف و امضا', 'ارجاع و پیگیریِ نامه'],
  },
  {
    title: 'یادداشت‌ها',
    icon: 'notes',
    description: 'یادداشت‌های شخصی و تیمی برای سازمان‌دهیِ دانش، مستندات و ایده‌ها در کنارِ پروژه‌ها.',
    features: ['یادداشتِ شخصی و تیمی', 'سازمان‌دهی با پوشه و برچسب', 'پیوند به پروژه و وظیفه'],
  },
  {
    title: 'پروندهٔ مشتریان',
    icon: 'crm',
    description: 'اطلاعاتِ مشتریان، تعاملات و پیگیری‌ها در یک پروندهٔ منسجم برای تیمِ فروش و پشتیبانی.',
    features: ['پروندهٔ کاملِ هر مشتری', 'تاریخچهٔ تعامل و تماس', 'پیگیریِ فرصت‌ها و قرارها'],
  },
  {
    title: 'مانیتورینگ تیم',
    icon: 'monitor',
    description: 'نمای مدیریتی از عملکردِ تیم — بارِ کاریِ اعضا، پیشرفتِ پروژه‌ها و گزارش‌های کلیدی.',
    features: ['بارِ کاری و ظرفیتِ اعضا', 'پیشرفتِ همهٔ پروژه‌ها', 'گزارش و شاخص‌های کلیدی'],
  },
];

export const ONBOARDING_KEY = 'mizito_onboarded';

export function hasCompletedOnboarding(): boolean {
  return window.localStorage.getItem(ONBOARDING_KEY) === '1';
}

export function OnboardingPage() {
  const navigate = useNavigate();
  const [stepIdx, setStepIdx] = useState(0);
  const step = STEPS[stepIdx];
  const total = STEPS.length;

  function finish(): void {
    window.localStorage.setItem(ONBOARDING_KEY, '1');
    navigate('/', { replace: true });
  }

  function skip(): void {
    finish();
  }

  function next(): void {
    if (stepIdx + 1 < total) setStepIdx(stepIdx + 1);
    else finish();
  }

  function back(): void {
    if (stepIdx > 0) setStepIdx(stepIdx - 1);
  }

  return (
    <div className="ob-root" role="dialog" aria-modal="true">
      <div className="ob-card">
        <div className="ob-cap">
          <span className="lg" />
          <span className="nm">مدیریت پروژه تدبیر</span>
          <span className="pre">راهنمای آشنایی اولیه</span>
        </div>
        <div className="ob-body">
          <div className="obhero">
            <div className="obtag">گام {faNum(stepIdx + 1)} از {faNum(total)}</div>
            <div className="obicon"><Icon name={step.icon} size={32} /></div>
          </div>
          <div className="obtext">
            <h2>{step.title}</h2>
            <p>{step.description}</p>
            <ul className="obfeat">
              {step.features.map((f, i) => (
                <li key={i}><Icon name="check" size={12} /><span>{f}</span></li>
              ))}
            </ul>
          </div>
          <div className="obnav">
            {stepIdx > 0 ? (
              <button type="button" className="obbtn ghost" onClick={back}>
                <Icon name="caret" size={13} />گامِ قبل
              </button>
            ) : (
              <button type="button" className="obbtn ghost" onClick={skip}>ردکردنِ راهنما</button>
            )}
            <button type="button" className="obbtn" onClick={next}>
              {stepIdx + 1 === total ? 'شروعِ کار با مدیریت پروژه تدبیر' : 'گامِ بعد'}
              <Icon name={stepIdx + 1 === total ? 'check' : 'caret'} size={13} />
            </button>
          </div>
        </div>
        <div className="ob-foot">
          <div className="ob-dots">
            {STEPS.map((_, i) => (
              <span key={i} className={i === stepIdx ? 'obdot on' : 'obdot'} onClick={() => setStepIdx(i)} />
            ))}
          </div>
          <button type="button" className="ob-skip" onClick={skip}>ردکردن و ورود به میزکار</button>
        </div>
      </div>
    </div>
  );
}
