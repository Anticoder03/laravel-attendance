<x-app-layout>
<div class="max-w-7xl mx-auto mt-10 p-6 rounded shadow bg-white dark:bg-gray-800">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Monthly Attendance Report</h2>

    <form action="{{ route('attendance.monthly') }}" method="GET" class="mb-4 flex items-center space-x-2">
        <label class="font-semibold text-gray-700 dark:text-gray-300">Select Month:</label>
        <input type="month" name="month" value="{{ $month }}" class="border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition dark:bg-blue-500 dark:hover:bg-blue-600">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 dark:border-gray-600">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-700">
                    <th class="p-2 text-gray-700 dark:text-gray-300">Student Name</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Roll Number</th>
                    @for ($i = 1; $i <= $daysInMonth; $i++)
                        <th class="p-2 text-gray-700 dark:text-gray-300">{{ $i }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr class="border-b border-gray-300 dark:border-gray-600">
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->name }}</td>
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->roll_number }}</td>
                        @for ($i = 1; $i <= $daysInMonth; $i++)
                            @php
                                $date = $start->copy()->day($i)->toDateString();
                                $attendance = $student->attendances->firstWhere('date', $date);
                            @endphp
                            <td class="p-2 text-center">
                                @if($attendance)
                                    @if($attendance->status)
                                        <span class="text-green-600 dark:text-green-400 font-semibold">P</span>
                                    @else
                                        <span class="text-red-600 dark:text-red-400 font-semibold">A</span>
                                    @endif
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">-</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
