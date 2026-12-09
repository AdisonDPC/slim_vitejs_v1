import"./entry-app-7Rk1RgMM.js";var e=`/build/assets/img/asset-javascript-rUa6gnWw.svg`,t=`/build/assets/img/asset-vite-DcBtz0py.svg`;function n(e){let t=0,n=n=>{t=n,e.innerHTML=`Count is ${t}`};e.addEventListener(`click`,()=>n(t+1)),n(0)}document.querySelector(`#app`).innerHTML=`
  <div>
    <a href="https://vitejs.dev" target="_blank">
      <img src="${t}" class="logo" alt="Vite logo" />
    </a>
    <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank">
      <img src="${e}" class="logo vanilla" alt="JavaScript logo" />
    </a>
    <h1>Hello Vite in Slim PHP!</h1>
    <div class="card">
      <button id="counter" type="button"></button>
    </div>
    <p class="read-the-docs">
      Click on the Vite logo to learn more
    </p>
  </div>
`,n(document.querySelector(`#counter`));