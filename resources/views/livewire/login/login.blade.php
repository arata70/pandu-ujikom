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
        gap: 48px;
        margin-left: 50px;
        padding: 16px;
        border: 1px solid #ccc;
        border-radius: 8px;
        background-color: #fff;
        height: 550px;
        margin-top: 40px;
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
            <div class="jdl ">
                <H3>Silahkan Login</H3>
            </div>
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
                    <input type="text" required placeholder="Username" pattern="[A-Za-z][A-Za-z0-9\-]*" minlength="3"
                        maxlength="30" title="Only letters, numbers or dash" />
                </label>

            </div>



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
                    <input type="password" required placeholder="Password" minlength="8"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="Must be more than 8 characters, including number, lowercase letter, uppercase letter" />
                </label>
                <p class="validator-hint hidden">
                    Must be more than 8 characters, including
                    <br />At least one number <br />At least one lowercase letter <br />At least one uppercase letter
                </p>
            </div>
            <div class="buton">
                <button class="btn w-full">Sumbit</button>
            </div>
        </div>

    </div>
</div>