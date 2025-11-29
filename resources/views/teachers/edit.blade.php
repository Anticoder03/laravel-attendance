<x-app-layout>
<div class="max-w-2xl mx-auto mt-10 p-6 bg-white dark:bg-gray-800 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Edit Teacher</h2>

    <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold text-gray-700 dark:text-gray-300">Name</label>
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="w-full border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            @error('email') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold text-gray-700 dark:text-gray-300">Employee ID</label>
            <input type="text" name="employee_id" value="{{ old('employee_id', $teacher->employee_id) }}" class="w-full border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            @error('employee_id') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-semibold text-gray-700 dark:text-gray-300">Subject</label>
            <input type="text" name="subject" value="{{ old('subject', $teacher->subject) }}" class="w-full border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            @error('subject') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition dark:bg-green-500 dark:hover:bg-green-600">
            Update Teacher
        </button>
    </form>
</div>
</x-app-layout>
