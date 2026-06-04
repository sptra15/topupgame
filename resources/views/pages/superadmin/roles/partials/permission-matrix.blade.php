<article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

    <div class="flex flex-col gap-4 min-[480px]:flex-row min-[480px]:items-end min-[480px]:justify-between">

        <div>

            <h3 class="font-black">
                Permission Matrix
            </h3>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Pilih hak akses yang diberikan kepada role.
            </p>

        </div>

        <p class="text-sm text-gray-400">

            Selected:

            <span
                x-text="{{ $model }}.length"
                class="font-black text-violet-400">
            </span>

        </p>

    </div>

    <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">

        <template
            x-for="group in permissionGroups"
            :key="group.key">

            <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-4">

                <div class="flex items-start justify-between gap-3">

                    <div class="min-w-0">

                        <h4 class="font-black">

                            <span x-text="group.icon"></span>

                            <span
                                x-text="group.label"
                                class="ml-1">
                            </span>

                        </h4>

                        <p
                            x-text="group.description"
                            class="mt-2 text-xs leading-relaxed text-gray-500">
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="toggleGroupPermissions(
                            group,
                            '{{ $model === 'newRole.permissions' ? 'new' : 'edit' }}'
                        )"
                        :disabled="{{ $disabledCondition }}"
                        :class="isGroupSelected(group, {{ $model }})
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                        class="shrink-0 rounded-xl border px-3 py-2 text-[10px] font-black transition disabled:cursor-not-allowed disabled:opacity-50">

                        <span
                            x-text="isGroupSelected(group, {{ $model }})
                                ? 'CLEAR'
                                : 'SELECT ALL'">
                        </span>

                    </button>

                </div>

                <div class="mt-4 space-y-3">

                    <template
                        x-for="permission in group.permissions"
                        :key="permission.key">

                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-3 transition hover:bg-white/10">

                            <input
                                type="checkbox"
                                :value="permission.key"
                                x-model="{{ $model }}"
                                :disabled="{{ $disabledCondition }}"
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-white/20 bg-slate-900 text-violet-600 focus:ring-violet-500 disabled:cursor-not-allowed disabled:opacity-50">

                            <span class="min-w-0">

                                <span
                                    x-text="permission.label"
                                    class="block text-sm font-semibold text-gray-300">
                                </span>

                                <span
                                    x-text="permission.description"
                                    class="mt-1 block text-xs leading-relaxed text-gray-500">
                                </span>

                            </span>

                        </label>

                    </template>

                </div>

            </article>

        </template>

    </div>

</article>
