function t({ name: columnName, recordKey, state: initialState }) {
    return {
        error: undefined,
        isLoading: false,
        state: initialState ?? null,   // string | number | null

        init() {
            Livewire.hook("commit", ({ component, succeed }) => {
                succeed(() => {
                    this.$nextTick(() => {
                        if (this.isLoading) return;
                        const wireId = this.$root.closest("[wire\\:id]")?.attributes["wire:id"]?.value;
                        if (component.id !== wireId) return;

                        const serverVal = this.getServerState();
                        if (serverVal === undefined || serverVal == this.state) return;

                        this.state = serverVal;
                    });
                });
            });

            this.$watch("state", async (newValue) => {
                const serverValue = this.getServerState();
                // loose equality because select can return string while db might be int
                if (serverValue === undefined || serverValue == newValue) return;

                this.isLoading = true;

                const response = await this.$wire.updateTableColumnState(
                    columnName,
                    recordKey,
                    newValue
                );

                this.error = response?.error ?? undefined;

                if (!this.error && this.$refs.serverState) {
                    this.$refs.serverState.value = newValue ?? "";
                }

                this.isLoading = false;
            });
        },

        getServerState() {
            const val = this.$refs.serverState?.value;
            return val === "" ? null : val;
        }
    };
}

export { t as default };
