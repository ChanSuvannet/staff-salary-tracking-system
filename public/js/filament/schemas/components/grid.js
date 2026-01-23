// grid.js
function g(){return{columns:1,init(){this.updateColumns()},updateColumns(){let e=this.$el.getBoundingClientRect().width;this.columns=e<640?1:e<1024?2:e<1280?3:4}}}
export{g as default};
