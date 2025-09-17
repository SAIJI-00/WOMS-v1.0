<div class="mb-2 p-2 bg-white rounded-md">
    <select id="assigned-personnel" name="personnel_id"
        class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600">
        <option value="" disabled selected>Assigned Personnel</option>
        @foreach ($userPersonnel as $userPersonnels)
            <option value="{{ $userPersonnels->id }}">{{ $userPersonnels->profile->lname.', '.$userPersonnels->profile->fname.' '.$userPersonnels->profile->prefix }}</option>
        @endforeach
    </select>
</div>