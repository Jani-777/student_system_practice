<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Student List</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">

                    <form action="{{ route('students.store') }}" method="POST" class="mb-6">
                        @csrf
                        <input type="text" name="student_id" placeholder="ID" class="rounded border-gray-300">
                        <input type="text" name="name" placeholder="Full Name" class="rounded border-gray-300">
                        <input type="text" name="course" placeholder="Course" class="rounded border-gray-300">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Add Student</button>
                    </form>

                <div class="mb-4 text-right">
                    <a href="{{ route('students.export') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                        Export to Excel (CSV)
                    </a>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2">Student ID</th>
                            <th class="p-2">Name</th>
                            <th class="p-2">Course</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $s)
                            <tr class="border-b">
                                <td class="p-2">{{ $s->student_id }}</td>
                                <td class="p-2">{{ $s->name }}</td>
                                <td class="p-2">{{ $s->course }}</td>
                                    <td class="p-2">
                                        <a href="{{ route('students.edit', $s->id) }}" class="text-blue-600 underline mr-2">Edit</a>
                                        <form action="{{ route('students.destroy', $s->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 underline">Delete</button>
                                        </form>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>