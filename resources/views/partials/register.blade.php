<section id="register" class="relative py-10 sm:py-14 bg-waba-sage/30">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 reveal">
                <p class="font-semibold mb-1">Please fix the following:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @if ($errors->has('photos') || $errors->has('photos.*'))
                    <p class="mt-2 text-xs">Please return to step 3 and upload your 6 photos again.</p>
                @endif
            </div>
        @endif

        <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data"
              x-data="registerWizard({{ $errors->any() ? ($errors->has('photos') || $errors->has('photos.*') ? 3 : 4) : 1 }})"
              @submit="syncInput(); submitting = true"
              class="reveal">

            @csrf

            {{-- File input kept outside hidden step panels so browsers include files on submit --}}
            <input type="file" name="photos[]" multiple accept="image/jpeg,image/png"
                   class="sr-only" x-ref="photoInput" @change="handlePhotos($event)" tabindex="-1" aria-hidden="true">

            {{-- Progress header --}}
            <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs font-medium text-waba-orange uppercase tracking-wide">Step <span x-text="step"></span> of 4</p>
                        <h2 class="font-heading font-bold text-lg text-waba-teal" x-text="stepTitle"></h2>
                    </div>
                    <span class="text-sm font-semibold text-gray-400" x-text="Math.round((step/4)*100) + '%'"></span>
                </div>

                <div class="h-2 rounded-full bg-gray-100 overflow-hidden mb-5">
                    <div class="h-full rounded-full transition-all duration-500"
                         style="background: linear-gradient(90deg, #F5A04C, #F2B544);"
                         :style="'width:' + (step/4*100) + '%'"></div>
                </div>

                <div class="grid grid-cols-4 gap-2">
                    <template x-for="(label, i) in stepLabels" :key="i">
                        <button type="button" @click="goTo(i+1)"
                                class="flex flex-col items-center gap-1.5 group"
                                :class="step >= i+1 ? 'cursor-pointer' : 'cursor-default'">
                            <span class="step-dot w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2"
                                  :class="step > i+1 ? 'bg-waba-teal border-waba-teal text-white' : (step === i+1 ? 'border-waba-orange text-waba-orange bg-waba-orange/10' : 'border-gray-200 text-gray-400 bg-white')">
                                <span x-show="step <= i+1" x-text="i+1"></span>
                                <svg x-show="step > i+1" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 7l3 3 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="text-[10px] sm:text-xs font-medium text-center leading-tight hidden sm:block"
                                  :class="step === i+1 ? 'text-waba-teal' : 'text-gray-400'" x-text="label"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- ===== STEP 1: Personal ===== --}}
            <div x-show="step === 1" x-cloak class="step-panel bg-white rounded-2xl shadow-sm p-6 sm:p-8">
                <p class="text-sm text-gray-500 mb-6">Let's start with your basic information. / Anza na taarifa zako za msingi.</p>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <x-label en="Full Name" sw="Majina yako Kamili" required />
                        <input type="text" name="name" x-ref="name" value="{{ old('name') }}" class="waba-input" placeholder="e.g. Asha Juma">
                    </div>
                    <div>
                        <x-label en="Gender" sw="Jinsia" />
                        <div class="flex gap-3 mt-1">
                            @foreach (['male' => 'Male / Mwanaume', 'female' => 'Female / Mwanamke'] as $val => $lbl)
                                <label class="waba-radio-pill">
                                    <input type="radio" name="gender" value="{{ $val }}" class="peer sr-only" @checked(old('gender') === $val)>
                                    <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">{{ $lbl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <x-label en="Date of Birth" sw="Tarehe ya kuzaliwa" required />
                        <input type="date" name="dob" x-ref="dob" value="{{ old('dob') }}" class="waba-input">
                    </div>
                    <div>
                        <x-label en="Mobile Phone" sw="Namba ya simu" required />
                        <input type="tel" name="phone" x-ref="phone" value="{{ old('phone') }}" class="waba-input" placeholder="+255 7XX XXX XXX">
                    </div>
                    <div>
                        <x-label en="Email Address" sw="Barua Pepe" required />
                        <input type="email" name="email" x-ref="email" value="{{ old('email') }}" class="waba-input" placeholder="you@example.com">
                    </div>
                    <div>
                        <x-label en="Residential Address" sw="Mahali unapoishi" />
                        <input type="text" name="address" value="{{ old('address') }}" class="waba-input">
                    </div>
                    <div>
                        <x-label en="Nationality" sw="Uraia" />
                        <input type="text" name="nationality" value="{{ old('nationality', 'Tanzanian') }}" class="waba-input">
                    </div>
                    <div class="sm:col-span-2">
                        <x-label en="Do you have a valid National ID (NIDA) or Passport?" sw="Je una kitambulisho cha Nida au Passport?" />
                        <div class="flex gap-3 mt-1">
                            <label class="waba-radio-pill">
                                <input type="radio" name="has_id" value="1" class="peer sr-only" x-model="hasId" @checked(old('has_id') === '1')>
                                <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">Yes / Ndio</span>
                            </label>
                            <label class="waba-radio-pill">
                                <input type="radio" name="has_id" value="0" class="peer sr-only" x-model="hasId" @checked(old('has_id', '0') === '0')>
                                <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">No / Hapana</span>
                            </label>
                        </div>
                    </div>
                    <div class="sm:col-span-2" x-show="hasId === '1'" x-cloak x-transition>
                        <x-label en="National ID / Passport Number" sw="Namba ya Kitambulisho" />
                        <input type="text" name="id_number" value="{{ old('id_number') }}" class="waba-input">
                    </div>
                </div>
            </div>

            {{-- ===== STEP 2: Professional ===== --}}
            <div x-show="step === 2" x-cloak class="step-panel bg-white rounded-2xl shadow-sm p-6 sm:p-8">
                <p class="text-sm text-gray-500 mb-6">Tell us about your photography background. / Tuambie kuhusu uzoefu wako wa upigaji picha.</p>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <x-label en="Years of experience" sw="Uzoefu wa miaka mingapi" />
                        <select name="experience" x-ref="experience" class="waba-input">
                            <option value="">Select / Chagua</option>
                            @foreach (['<1' => 'Less than 1 year', '1-3' => '1 – 3 years', '4-6' => '4 – 6 years', '7-10' => '7 – 10 years', '>10' => 'More than 10 years'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('experience') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label en="Camera type" sw="Aina ya camera" />
                        <input type="text" name="camera" value="{{ old('camera') }}" class="waba-input" placeholder="e.g. Canon EOS R6">
                    </div>
                    <div class="sm:col-span-2">
                        <x-label en="Professional Status" sw="Hali ya Kitaalamu" required />
                        <div class="flex flex-wrap gap-3 mt-1">
                            @foreach (['professional' => 'Professional / Mtaalamu', 'part-time' => 'Part-time / Muda', 'amateur' => 'Amateur / Anayejifunza'] as $val => $lbl)
                                <label class="waba-radio-pill">
                                    <input type="radio" name="professional_status" value="{{ $val }}" class="peer sr-only" x-ref="professional_status" @checked(old('professional_status') === $val)>
                                    <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">{{ $lbl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <x-label en="Areas of specialization" sw="Maeneo ya utaalam" required />
                        <div class="grid sm:grid-cols-3 gap-3 mt-1">
                            @php $oldSpecs = old('specialties', []); @endphp
                            @foreach ([
                                'landscape' => ['Landscape', 'Mazingira'],
                                'wildlife' => ['Wildlife', 'Wanyamapori'],
                                'culture' => ['Culture', 'Kitamaduni'],
                                'underwater' => ['Underwater', 'Chini ya maji'],
                                'street' => ['Street', 'Mtaani'],
                            ] as $val => $lbl)
                                <label class="waba-check">
                                    <input type="checkbox" name="specialties[]" value="{{ $val }}" class="peer sr-only specialty-cb" @checked(in_array($val, $oldSpecs))>
                                    <span class="waba-check-inner peer-checked:border-waba-orange peer-checked:bg-waba-orange/10">
                                        <span class="font-medium text-sm text-gray-800">{{ $lbl[0] }}</span>
                                        <span class="block text-xs text-gray-500 italic">{{ $lbl[1] }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <x-label en="Social media profiles" sw="Mitandao ya kijamii" />
                        <input type="text" name="social_links" value="{{ old('social_links') }}" class="waba-input" placeholder="Instagram, Behance, website…">
                    </div>
                </div>
            </div>

            {{-- ===== STEP 3: Exhibition + Photos ===== --}}
            <div x-show="step === 3" x-cloak class="step-panel bg-white rounded-2xl shadow-sm p-6 sm:p-8">
                <p class="text-sm text-gray-500 mb-6">Share your motivation and portfolio. / Shiriki msukumo wako na kazi zako.</p>
                <div class="space-y-5">
                    <div>
                        <x-label en="Prior photography exhibitions?" sw="Umewahi kushiriki maonyesho?" />
                        <div class="flex gap-3 mt-1">
                            <label class="waba-radio-pill">
                                <input type="radio" name="prior_exhibition" value="1" class="peer sr-only" x-model="priorExhibition" @checked(old('prior_exhibition') === '1')>
                                <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">Yes / Ndio</span>
                            </label>
                            <label class="waba-radio-pill">
                                <input type="radio" name="prior_exhibition" value="0" class="peer sr-only" x-model="priorExhibition" @checked(old('prior_exhibition', '0') === '0')>
                                <span class="peer-checked:bg-waba-teal peer-checked:text-white waba-pill-inner">No / Hapana</span>
                            </label>
                        </div>
                    </div>
                    <div x-show="priorExhibition === '1'" x-cloak x-transition>
                        <x-label en="Which exhibition(s)?" sw="Yapi?" />
                        <textarea name="prior_details" rows="2" class="waba-input" placeholder="Name the exhibition(s)…">{{ old('prior_details') }}</textarea>
                    </div>
                    <div>
                        <x-label en="Your motivation for this exhibition" sw="Msukumo wako" required />
                        <textarea name="motivation" x-ref="motivation" rows="4" class="waba-input" placeholder="Tell us why you want to be part of this…">{{ old('motivation') }}</textarea>
                        <p class="text-xs text-gray-400 mt-1">Minimum 20 characters</p>
                    </div>
                    <div>
                        <x-label en="Upload 6 original photographs" sw="Picha 6 asilia" required />
                        <div class="mt-2 rounded-xl border-2 border-dashed border-waba-sage bg-waba-offwhite p-6 text-center transition hover:border-waba-orange"
                             :class="photos.length === 6 ? 'border-waba-orange bg-waba-orange/5' : ''">
                            <button type="button" @click="$refs.photoInput.click()"
                                    class="font-semibold text-waba-teal hover:text-waba-orange transition">
                                Click to select photos / Bofya kuchagua picha
                            </button>
                            <p class="text-xs text-gray-500 mt-1">JPG or PNG · max 5MB each · exactly 6 required</p>
                            <p class="mt-2 text-sm font-semibold"
                               :class="photos.length === 6 ? 'text-waba-teal' : 'text-waba-orange'"
                               x-text="photos.length + ' / 6 selected'"></p>
                        </div>
                        <div x-show="photos.length" x-cloak class="grid grid-cols-3 sm:grid-cols-6 gap-2 mt-3">
                            <template x-for="(p, i) in photos" :key="i">
                                <div class="relative group aspect-square rounded-lg overflow-hidden ring-1 ring-gray-200">
                                    <img :src="p.url" class="w-full h-full object-cover">
                                    <button type="button" @click="removePhoto(i)"
                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-black/60 text-white text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition">×</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== STEP 4: Review ===== --}}
            <div x-show="step === 4" x-cloak class="step-panel bg-white rounded-2xl shadow-sm p-6 sm:p-8">
                <p class="text-sm text-gray-500 mb-6">Review your details before submitting. / Hakiki taarifa zako kabla ya kuwasilisha.</p>

                <div class="space-y-4 text-sm">
                    <div class="rounded-xl bg-waba-offwhite p-4">
                        <h4 class="font-semibold text-waba-teal mb-2">Personal</h4>
                        <p class="font-medium text-gray-800" x-text="summaryData.name || '—'"></p>
                        <p class="text-gray-500 mt-1" x-text="summaryData.gender || '—'"></p>
                        <p class="text-gray-500" x-text="summaryData.dob || '—'"></p>
                        <p class="text-gray-500 mt-1" x-text="[summaryData.email, summaryData.phone].filter(Boolean).join(' · ') || '—'"></p>
                        <p class="text-gray-500" x-show="summaryData.address" x-text="summaryData.address"></p>
                    </div>
                    <div class="rounded-xl bg-waba-offwhite p-4">
                        <h4 class="font-semibold text-waba-teal mb-2">Professional</h4>
                        <p x-text="summaryData.status || '—'"></p>
                        <p class="text-gray-500" x-text="summaryData.experience || '—'"></p>
                        <p class="text-gray-500" x-text="summaryData.camera || '—'"></p>
                        <p class="text-gray-500 mt-1" x-text="summaryData.specialties || '—'"></p>
                    </div>
                    <div class="rounded-xl bg-waba-offwhite p-4">
                        <h4 class="font-semibold text-waba-teal mb-2">Portfolio</h4>
                        <p class="text-gray-600 line-clamp-3" x-text="summaryData.motivation || '—'"></p>
                        <p class="text-gray-500 mt-2" x-text="photos.length + ' photos selected'"></p>
                        <div x-show="photos.length" class="grid grid-cols-3 sm:grid-cols-6 gap-2 mt-3">
                            <template x-for="(p, i) in photos" :key="'review-' + i">
                                <div class="aspect-square rounded-lg overflow-hidden ring-1 ring-gray-200">
                                    <img :src="p.url" class="w-full h-full object-cover" alt="">
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <label class="flex items-start gap-3 cursor-pointer mt-6">
                    <input type="checkbox" name="consent" value="1" required x-model="consent"
                           class="mt-1 w-4 h-4 rounded border-gray-300 text-waba-orange focus:ring-waba-orange">
                    <span class="text-sm text-gray-600">
                        I confirm the information is accurate and the photographs are my original work.
                        <span class="block text-gray-400 italic">Nathibitisha taarifa ni sahihi na picha ni kazi yangu asilia.</span>
                    </span>
                </label>
            </div>

            {{-- Navigation --}}
            <div class="flex items-center justify-between mt-6 gap-4">
                <button type="button" @click="prev()" x-show="step > 1"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-white transition">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 4L4 10l6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Back
                </button>
                <div class="flex-1" x-show="step === 1"></div>

                <button type="button" @click="next()" x-show="step < 4"
                        class="ml-auto inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-white text-sm font-semibold shadow-md hover:-translate-y-0.5 transition"
                        style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                    Continue
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 9h10M9 4l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <button type="submit" x-show="step === 4" x-cloak
                        :disabled="photos.length !== 6 || !consent || submitting"
                        class="ml-auto inline-flex items-center gap-2 px-8 py-3 rounded-full text-white font-semibold shadow-lg hover:-translate-y-0.5 transition disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                        style="background: linear-gradient(90deg, #F5A04C, #F2B544);">
                    <span x-show="!submitting">Submit Registration</span>
                    <span x-show="submitting" x-cloak>Submitting…</span>
                    <svg x-show="!submitting" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 9h10M9 4l5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>

            <p x-show="stepError" x-text="stepError" x-cloak class="mt-3 text-sm text-red-600 text-center"></p>
        </form>
    </div>
</section>

@push('scripts')
<script>
function registerWizard(initialStep = 1) {
    return {
        step: initialStep,
        stepLabels: ['Personal', 'Professional', 'Portfolio', 'Review'],
        hasId: @json(old('has_id', '')),
        priorExhibition: @json(old('prior_exhibition', '0')),
        consent: false,
        photos: [],
        summaryData: {},
        submitting: false,
        stepError: '',

        init() {
            if (this.step === 4) {
                this.$nextTick(() => this.buildSummary());
            }
        },

        get stepTitle() {
            return ['Personal Details', 'Professional Profile', 'Exhibition & Photos', 'Review & Submit'][this.step - 1];
        },

        buildSummary() {
            const form = this.$root;
            const status = form.querySelector('input[name="professional_status"]:checked');
            const gender = form.querySelector('input[name="gender"]:checked');
            const specs = [...form.querySelectorAll('.specialty-cb:checked')].map(c => {
                const label = c.closest('label')?.querySelector('.font-medium');
                return label ? label.textContent.trim() : c.value;
            });
            const statusLabels = { professional: 'Professional', 'part-time': 'Part-time', amateur: 'Amateur' };
            const genderLabels = { male: 'Male', female: 'Female' };
            const exp = form.querySelector('[name="experience"]');

            this.summaryData = {
                name: form.querySelector('[name="name"]')?.value.trim() || '',
                email: form.querySelector('[name="email"]')?.value.trim() || '',
                phone: form.querySelector('[name="phone"]')?.value.trim() || '',
                dob: form.querySelector('[name="dob"]')?.value || '',
                gender: gender ? genderLabels[gender.value] || gender.value : '',
                address: form.querySelector('[name="address"]')?.value.trim() || '',
                status: status ? statusLabels[status.value] || status.value : '',
                experience: exp?.selectedOptions?.[0]?.textContent?.trim() || '',
                camera: form.querySelector('[name="camera"]')?.value.trim() || '',
                specialties: specs.join(', ') || '',
                motivation: form.querySelector('[name="motivation"]')?.value.trim() || '',
            };
        },

        validateStep() {
            this.stepError = '';
            if (this.step === 1) {
                if (!this.$refs.name?.value.trim()) return this.fail('Please enter your full name.');
                if (!this.$refs.dob?.value) return this.fail('Please enter your date of birth.');
                if (!this.$refs.phone?.value.trim()) return this.fail('Please enter your phone number.');
                if (!this.$refs.email?.value.trim()) return this.fail('Please enter your email address.');
            }
            if (this.step === 2) {
                if (!this.$root.querySelector('input[name="professional_status"]:checked'))
                    return this.fail('Please select your professional status.');
                if (!this.$root.querySelectorAll('.specialty-cb:checked').length)
                    return this.fail('Please select at least one specialty.');
            }
            if (this.step === 3) {
                if (!this.$refs.motivation?.value.trim() || this.$refs.motivation.value.trim().length < 20)
                    return this.fail('Please write your motivation (at least 20 characters).');
                if (this.photos.length !== 6)
                    return this.fail('Please upload exactly 6 photographs.');
            }
            return true;
        },

        fail(msg) { this.stepError = msg; return false; },

        next() {
            if (!this.validateStep()) return;
            if (this.step < 4) {
                this.step++;
                if (this.step === 4) this.buildSummary();
            }
            window.scrollTo({ top: document.getElementById('register').offsetTop - 80, behavior: 'smooth' });
        },

        prev() {
            this.stepError = '';
            if (this.step > 1) this.step--;
            window.scrollTo({ top: document.getElementById('register').offsetTop - 80, behavior: 'smooth' });
        },

        goTo(n) {
            if (n < this.step) {
                this.step = n;
                if (n === 4) this.buildSummary();
                return;
            }
            for (let s = this.step; s < n; s++) {
                this.step = s;
                if (!this.validateStep()) return;
            }
            this.step = n;
            if (n === 4) this.buildSummary();
        },

        handlePhotos(e) {
            const incoming = Array.from(e.target.files);
            for (const file of incoming) {
                if (this.photos.length >= 6) break;
                if (!['image/jpeg', 'image/png'].includes(file.type)) continue;
                if (file.size > 5 * 1024 * 1024) { alert(`${file.name} exceeds 5MB`); continue; }
                this.photos.push({ file, url: URL.createObjectURL(file) });
            }
            this.syncInput();
            e.target.value = '';
        },

        removePhoto(i) {
            URL.revokeObjectURL(this.photos[i].url);
            this.photos.splice(i, 1);
            this.syncInput();
        },

        syncInput() {
            const input = this.$refs.photoInput;
            if (!input) return;
            const dt = new DataTransfer();
            this.photos.forEach(p => dt.items.add(p.file));
            input.files = dt.files;
        },
    };
}
</script>
@endpush
