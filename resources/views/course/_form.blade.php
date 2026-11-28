<x-form-input name="name" label="Name" type="text" :value="($course->name ?? null)" />
<x-form-textarea name="description" label="Description" :value="($course->description ?? null)" />
<x-form-input name="duration" label="Duration (weeks)" type="number" :value="($course->duration ?? null)" min="1" />
<x-form-input name="fee" label="Fee" type="number" :value="($course->fee ?? null)" min="0" step="0.01" />
<label for="difficulty">Difficulty</label><select id="difficulty" name="difficulty">@foreach (['Easy','Medium','Hard'] as $level)<option @selected(old('difficulty', ($course->difficulty ?? null)) === $level)>{{ $level }}</option>@endforeach</select>
<input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', ($course->is_active ?? true)))> Active</label>
