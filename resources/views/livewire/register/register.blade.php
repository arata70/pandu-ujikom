<style>
    .parent {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        grid-template-rows: repeat(7, 1fr);
        gap: 8px;
    }

    .div1 {
        grid-column: span 4 / span 4;
        grid-row: span 7 / span 7;
    }

    .div2 {
        grid-column: span 2 / span 2;
        grid-row: span 7 / span 7;
        grid-column-start: 5;

    }

    .box {
        display: grid;
        grid-template-columns: 1fr;
        grid-template-rows: repeat(5, auto) 1fr auto;
        gap: 24px;
        margin-left: 20px;
        padding: 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #fff;
        height: 660px;
    }

    ,
    .user {
        position: relative;
        margin-top: 40px;
    }

    .button {
        width: 40px;
    }

    .jdl {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
    }

    input {
        width: 400px;
        margin-top: 4px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        ma
    }
</style>
<div class="parent">
    <div class="div1">1</div>
    <div class="div2">
        <div class="box">
            <div class="jdl">
                <h3>Silahkan Register</h3>
            </div>

            <!-- Alert sukses -->
            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Form Livewire -->
            <form wire:submit.prevent="register">

                <!-- Username -->
                <div class="user">
                    <div>
                        <label for="">Username </label>
                    </div>
                    <label class="input validator">
                        <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <g stroke-linejoin="round" stroke-linecap="round" stroke-width="2.5" fill="none"
                                stroke="currentColor">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </g>
                        </svg>
                        <input type="text" wire:model="username" required placeholder="Username"
                            pattern="[A-Za-z][A-Za-z0-9\-]*" minlength="3" maxlength="30"
                            title="Only letters, numbers or dash" />
                    </label>
                    @error('username') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Lengkap -->
                <div class="nama">
                    <div>
                        <label for="">Nama Lengkap</label>
                    </div>
                    <label class="floating-label">
                        <input type="text" wire:model="name" placeholder="Nama Lengkap" class="input input-md" />
                    </label>
                    @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div class="email">
                    <div>
                        <label for="">Email</label>
                    </div>
                    <label class="input validator">
                        <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <g stroke-linejoin="round" stroke-linecap="round" stroke-width="2.5" fill="none"
                                stroke="currentColor">
                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </g>
                        </svg>
                        <input type="email" wire:model="email" placeholder="mail@site.com" required />
                    </label>
                    @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Alamat</legend>
                        <textarea class="textarea h-24" wire:model="alamat" placeholder="Alamat" required></textarea>
                    </fieldset>
                    @error('alamat') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Password -->
                <div class="password">
                    <div>
                        <label for="">Password</label>
                    </div>
                    <label class="input validator">
                        <svg class="h-[1em] opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <g stroke-linejoin="round" stroke-linecap="round" stroke-width="2.5" fill="none"
                                stroke="currentColor">
                                <path
                                    d="M2.586 17.414A2 2 0 0 0 2 18.828V21a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h1a1 1 0 0 0 1-1v-1a1 1 0 0 1 1-1h.172a2 2 0 0 0 1.414-.586l.814-.814a6.5 6.5 0 1 0-4-4z">
                                </path>
                                <circle cx="16.5" cy="7.5" r=".5" fill="currentColor"></circle>
                            </g>
                        </svg>
                        <input type="password" wire:model="password" required minlength="8" placeholder="Password" />
                    </label>
                    @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Submit Button -->
                <div class="buton">
                    <button type="submit" class="btn w-full">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>