// function num({name: i, recordKey: s, state: a}) {
//     return {
//         error: void 0,
//         isLoading: !1,
//         state: a != null ? Number(a) : null,

//         init() { /* same Livewire.hook sync as in text.js */ },

//         $watch("state", async () => {
//             let server = this.getServerState();
//             if (server === null || server === this.state) return;

//             this.isLoading = true;
//             let resp = await this.$wire.updateTableColumnState(i, s, this.state);
//             this.error = resp?.error;
//             if (!this.error && this.$refs.serverState) {
//                 this.$refs.serverState.value = this.state ?? "";
//             }
//             this.isLoading = false;
//         }),

//         getServerState() {
//             let v = this.$refs.serverState?.value;
//             return v === "" || v == null ? null : Number(v);
//         }
//     };
// }
