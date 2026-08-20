{{-- resources/views/subjects/_form.blade.php
     ------------------------------------------------------------
     Shared by both create.blade.php and edit.blade.php - this is
     the Blade equivalent of Phase 2's single subject_form.php that
     handled both "add" and "edit" with one form.

     old('name', $subject->name) means: if this field failed
     validation and the page reloaded, show what the user TYPED
     (old()); otherwise fall back to the model's existing value
     (useful on the edit form, empty on the create form since
     $subject is a blank new Subject() there).
     ------------------------------------------------------------ --}}
@csrf

<div class="field">
  <label for="name">Subject name *</label>
  <input type="text" id="name" name="name" placeholder="Database Systems"
         value="{{ old('name', $subject->name) }}" required maxlength="150">
  @error('name')
    <div class="hint" style="color:var(--clay);">{{ $message }}</div>
  @enderror
</div>

<div class="field-row">
  <div class="field">
    <label for="code">Course code</label>
    <input type="text" id="code" name="code" placeholder="CS301"
           value="{{ old('code', $subject->code) }}" maxlength="30">
  </div>
  <div class="field">
    <label for="exam_date">Exam date</label>
    <input type="date" id="exam_date" name="exam_date"
           value="{{ old('exam_date', optional($subject->exam_date)->format('Y-m-d')) }}">
  </div>
</div>

<div class="field">
  <label for="instructor">Instructor</label>
  <input type="text" id="instructor" name="instructor" placeholder="Dr. Mona Adel"
         value="{{ old('instructor', $subject->instructor) }}" maxlength="100">
</div>

<div class="field">
  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4"
            placeholder="What this course covers...">{{ old('description', $subject->description) }}</textarea>
</div>
