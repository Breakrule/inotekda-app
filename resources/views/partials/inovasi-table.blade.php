<table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">OPD</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Inovasi</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Inisiator</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tgl. Input</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Proposal</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
        @forelse ($inovasis as $inovasi)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $inovasi->nama_opd }}</td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $inovasi->nama_inovasi }}</td>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">{{ $inovasi->inisiator }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $inovasi->created_at->format('d-m-Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ Storage::url($inovasi->proposal_path) }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline">Lihat File</a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if ($inovasi->approved_at)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Approved
                        </span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            Belum di ACC
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                    @can('update', $inovasi)
                        <a href="{{ route('inovasi.edit', $inovasi) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Edit</a>
                    @endcan
                    @can('delete', $inovasi)
                        <form action="{{ route('inovasi.destroy', $inovasi) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus inovasi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                        </form>
                    @endcan
                    @can('approve', $inovasi)
                        @if (!$inovasi->approved_at)
                            <form action="{{ route('inovasi.approve', $inovasi) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-green-600 dark:text-green-400 hover:underline">Approve</button>
                            </form>
                        @endif
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada data inovasi yang diinput.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
