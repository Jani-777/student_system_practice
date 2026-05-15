<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Student</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    <div class="grid grid-cols-1 gap-4">
                        <input type="text" name="student_id" value="{{ $student->student_id }}" class="rounded border-gray-300">
                        <input type="text" name="name" value="{{ $student->name }}" class="rounded border-gray-300">
                        <input type="text" name="course" value="{{ $student->course }}" class="rounded border-gray-300">
                        <span>
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded w-min">Update</button>
                            <button type="submit" action="{{ route('students.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded w-min">Back</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>