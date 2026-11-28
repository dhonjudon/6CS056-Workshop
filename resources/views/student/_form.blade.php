<x-form-input name="name" label="Name" type="text" :value="($student->name ?? null)" />
<x-form-input name="email" label="Email" type="email" :value="($student->email ?? null)" />
<x-form-input name="phone" label="Phone" type="tel" :value="($student->phone ?? null)" />
<x-form-textarea name="address" label="Address" :value="($student->address ?? null)" />
<x-form-input name="date_of_birth" label="Date of birth" type="date" :value="(isset($student) ? $student->date_of_birth?->format('Y-m-d') : null)" />
