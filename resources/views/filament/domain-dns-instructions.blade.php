{{-- راهنمای رکوردهای DNS برای تأییدِ دامنهٔ سفارشی --}}
<div class="fi-modal-content space-y-4 text-sm">
    <p class="text-gray-600 dark:text-gray-300">
        برای اتصالِ این دامنه، دو رکوردِ زیر را در پنلِ DNS دامنهٔ خود بسازید.
        رکوردِ TXT مالکیتِ دامنه را اثبات می‌کند و رکوردِ CNAME ترافیک را به
        سرورِ پلتفرم هدایت می‌کند.
    </p>

    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
        <table class="w-full text-right">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="p-3 font-semibold">نوع</th>
                    <th class="p-3 font-semibold">نام (Host)</th>
                    <th class="p-3 font-semibold">مقدار (Value)</th>
                    <th class="p-3 font-semibold">کاربرد</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($instructions as $record)
                    <tr>
                        <td class="p-3 font-mono font-semibold">{{ $record['type'] }}</td>
                        <td class="p-3 font-mono break-all">{{ $record['host'] }}</td>
                        <td class="p-3 font-mono break-all">{{ $record['value'] }}</td>
                        <td class="p-3 text-gray-600 dark:text-gray-300">{{ $record['purpose'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="text-gray-500 dark:text-gray-400">
        پس از ساختِ رکوردها و انتشارِ DNS (معمولاً چند دقیقه تا چند ساعت)،
        دکمهٔ «بررسی تأیید» را بزنید.
    </p>
</div>
