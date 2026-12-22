{{-- Brand light surface (cream canvas, white cards, lime accents) for customer transaction pages. --}}
<style>
    #customer-main-content:has(.ct-light) {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #customer-main-content:has(.ct-light) > footer {
        background-color: #F4F5ED !important;
        border-top-color: #E5E6DD !important;
        color: #787870 !important;
    }
    body:has(.ct-light) {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    body:has(.ct-light) > footer {
        border-top-color: #E5E6DD !important;
        color: #787870 !important;
    }
    .ct-light {
        font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
    }
    .ct-light input[type="radio"],
    .ct-light input[type="checkbox"] {
        accent-color: #556614;
    }

    /* Status badge & flash classes come from models/controllers shared with the dark admin panel,
       so they are re-toned here for the light surface. */
    body:has(.ct-light) main .bg-amber-500\/15,
    body:has(.ct-light) main .bg-amber-500\/10 { background-color: #EEF6D0; }
    body:has(.ct-light) main .text-amber-300 { color: #556614; }
    body:has(.ct-light) main .border-amber-500\/30 { border-color: #D5E59A; }
    body:has(.ct-light) main .text-sky-300 { color: #0369A1; }
    body:has(.ct-light) main .text-indigo-300 { color: #4338CA; }
    body:has(.ct-light) main .text-emerald-300 { color: #047857; }
    body:has(.ct-light) main .text-rose-300 { color: #BE123C; }
    body:has(.ct-light) main .text-purple-300 { color: #7E22CE; }
    body:has(.ct-light) main .bg-zinc-800 { background-color: #E5E6DD; }
    body:has(.ct-light) main .text-zinc-300 { color: #3A3D33; }
    body:has(.ct-light) main .text-zinc-400 { color: #66665E; }
    body:has(.ct-light) main .border-white\/10 { border-color: #E6E7DF; }
</style>
