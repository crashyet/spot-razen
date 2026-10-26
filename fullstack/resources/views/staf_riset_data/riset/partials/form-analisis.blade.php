{{-- Formulir Jawaban Kuesioner Analisis Template --}}
<div class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 mb-6 shadow-xs">
    <div class="border-b border-[#E2E8F0] pb-3 mb-4">
        <h2 class="text-base font-bold text-[#0F172A]">Kuesioner Analisis Template</h2>
        <p class="text-xs text-[#64748B] mt-0.5">Template: <span class="font-semibold text-[#0F172A]">{{ $research->template->title }}</span> ({{ $research->template->code }})</p>
    </div>

    @if ($research->answers->isEmpty())
        <div class="p-4 rounded-xl bg-slate-50 text-xs text-[#64748B] text-center">
            Tidak ada pertanyaan dalam template ini.
        </div>
    @else
        <div class="space-y-5">
            @php
                $groupedAnswers = $research->answers->groupBy(function ($ans) {
                    return $ans->question ? $ans->question->section_name : 'Pertanyaan Umum';
                });
            @endphp

            @foreach ($groupedAnswers as $sectionName => $ansList)
                <div class="border border-[#E2E8F0] rounded-xl p-4 bg-[#F8FAFC]">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#1D2F8C] mb-3">{{ $sectionName }}</h3>
                    <div class="space-y-4">
                        @foreach ($ansList as $index => $answer)
                            @php
                                $q = $answer->question;
                            @endphp
                            @if ($q)
                                <div class="bg-white p-3.5 rounded-xl border border-[#E2E8F0]">
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <label class="block text-xs font-semibold text-[#0F172A]">
                                            {{ $loop->iteration }}. {{ $q->question_text }}
                                            @if ($q->is_mandatory)
                                                <span class="text-rose-500">*</span>
                                            @endif
                                        </label>
                                        @if ($q->scoring_factor_key)
                                            <span class="text-[10px] font-mono px-2 py-0.5 bg-slate-100 text-slate-600 rounded-md shrink-0">
                                                Faktor: {{ $q->scoring_factor_key }}
                                            </span>
                                        @endif
                                    </div>

                                    <input type="hidden" name="answers[{{ $answer->id }}][question_id]" value="{{ $q->id }}">

                                    @if ($q->field_type === 'textarea')
                                        <textarea
                                            name="answers[{{ $answer->id }}][answer_text]"
                                            rows="2"
                                            placeholder="Tuliskan temuan atau hasil analisis..."
                                            class="w-full px-3 py-2 text-xs bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                                        >{{ old("answers.{$answer->id}.answer_text", $answer->answer_text) }}</textarea>
                                    @elseif ($q->field_type === 'select' && !empty($q->options))
                                        <select
                                            name="answers[{{ $answer->id }}][answer_text]"
                                            class="w-full px-3 py-2 text-xs bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                                        >
                                            <option value="">-- Pilih Jawaban --</option>
                                            @foreach ($q->options as $opt)
                                                <option value="{{ $opt }}" {{ old("answers.{$answer->id}.answer_text", $answer->answer_text) == $opt ? 'selected' : '' }}>
                                                    {{ $opt }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input
                                            type="{{ $q->field_type === 'number' ? 'number' : 'text' }}"
                                            name="answers[{{ $answer->id }}][answer_text]"
                                            value="{{ old("answers.{$answer->id}.answer_text", $answer->answer_text) }}"
                                            placeholder="Jawaban analisis..."
                                            class="w-full px-3 py-2 text-xs bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white transition-colors"
                                        >
                                    @endif

                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="text-[11px] text-[#64748B]">Nilai Capaian Skor (0 - 100):</span>
                                        <input
                                            type="number"
                                            step="0.1"
                                            min="0"
                                            max="100"
                                            name="answers[{{ $answer->id }}][score_value]"
                                            value="{{ old("answers.{$answer->id}.score_value", $answer->score_value) }}"
                                            placeholder="Opsional (0-100)"
                                            class="w-32 px-2.5 py-1 text-xs bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-[#0F172A] focus:outline-hidden focus:border-[#1D2F8C] focus:bg-white"
                                        >
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
