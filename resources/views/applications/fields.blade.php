<label class="field">Empresa <input name="company" value="{{ old('company', $application->company ?? '') }}" required maxlength="200"></label>
<label class="field">Cargo <input name="title" value="{{ old('title', $application->title ?? '') }}" required maxlength="200"></label>
<label class="field">Link original da vaga <input type="url" name="job_url" value="{{ old('job_url', $application->job_url ?? '') }}"></label>
<label class="field">Fonte <input name="source" value="{{ old('source', $application->source ?? '') }}" maxlength="100"></label>
<label class="field">Salário <input name="salary" value="{{ old('salary', $application->salary ?? '') }}" maxlength="100"></label>
<label class="field">Data da candidatura <input type="date" name="applied_at" value="{{ old('applied_at', isset($application) ? $application->applied_at?->format('Y-m-d') : '') }}"></label>
<label class="field">Observações <textarea name="notes" rows="5" maxlength="5000">{{ old('notes', $application->notes ?? '') }}</textarea></label>
