import { Icon } from '@/components/Icon';

interface ModulePlaceholderProps {
  icon: string;
  title: string;
}

/** جانگهدارِ ماژول‌هایی که هنوز به فرانت‌اند متصل نشده‌اند. */
export function ModulePlaceholder({ icon, title }: ModulePlaceholderProps) {
  return (
    <div className="modph">
      <div className="mp-ic">
        <Icon name={icon} size={24} />
      </div>
      <h1>{title}</h1>
      <p>
        این ماژول در نقشهٔ راهِ ساختِ ماژول‌به‌ماژول قرار دارد و در گامِ بعدی به API متصل می‌شود.
        ماژول احراز هویت و داشبورد هم‌اکنون فعال‌اند.
      </p>
    </div>
  );
}
