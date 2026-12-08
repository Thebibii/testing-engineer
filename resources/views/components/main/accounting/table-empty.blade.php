@props(['colspan' => 1, 'message' => null])

<tr>
    <td colspan="{{ $colspan }}" class="px-5 py-12 text-center sm:px-6">
        <div class="flex flex-col items-center gap-2">
            <span class="flex size-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-white/5 dark:text-gray-500">
                <x-svg.list class="size-6" />
            </span>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $message ?? 'Belum ada data.' }}</p>
        </div>
    </td>
</tr>
