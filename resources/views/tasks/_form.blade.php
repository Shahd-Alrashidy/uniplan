{{-- resources/views/tasks/_form.blade.php
     Shared by create.blade.php and edit.blade.php --}}
@csrf

<div class="field">
  <label for="subject_id">Subject *</label>
  <select id="subject_id" name="subject_id" required>
    <option value="">Choose a subject...</option>
    @foreach ($subjects as $subject)
      <option value="{{ $subject->id }}"
        {{ (int) old('subject_id', $task->subject_id) === $subject->id ? 'selected' : '' }}>
        {{ $subject->name }}
      </option>
    @endforeach
  </select>
  @error('subject_id')
    <div class="hint" style="color:var(--clay);">{{ $message }}</div>
  @enderror
</div>

<div class="field">
  <label for="title">Task title *</label>
  <input type="text" id="title" name="title" placeholder="ERD Assignment"
         value="{{ old('title', $task->title) }}" required maxlength="150">
  @error('title')
    <div class="hint" style="color:var(--clay);">{{ $message }}</div>
  @enderror
</div>

<div class="field">
  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"
            placeholder="What needs to be done...">{{ old('description', $task->description) }}</textarea>
</div>

<div class="field-row">
  <div class="field">
    <label for="deadline">Deadline</label>
    {{-- datetime-local needs the "Y-m-d\TH:i" format specifically -
         optional() guards against calling ->format() on null when
         adding a brand new task with no deadline set yet. --}}
    <input type="datetime-local" id="deadline" name="deadline"
           value="{{ old('deadline', optional($task->deadline)->format('Y-m-d\TH:i')) }}">
  </div>
  <div class="field">
    <label for="priority">Priority *</label>
    <select id="priority" name="priority" required>
      @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
        <option value="{{ $value }}" {{ old('priority', $task->priority ?? 'medium') === $value ? 'selected' : '' }}>
          {{ $label }}
        </option>
      @endforeach
    </select>
  </div>
</div>

<div class="field">
  <label for="status">Status *</label>
  <select id="status" name="status" required>
    @foreach (['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
      <option value="{{ $value }}" {{ old('status', $task->status ?? 'pending') === $value ? 'selected' : '' }}>
        {{ $label }}
      </option>
    @endforeach
  </select>
</div>
