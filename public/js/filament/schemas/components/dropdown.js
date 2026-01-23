// dropdown.js
function d(){return{open:!1,toggle(){this.open=!this.open},close(){this.open=!1},init(){window.addEventListener("click",(e=>{this.$el.contains(e.target)||this.close()}))}}}
export{d as default};
