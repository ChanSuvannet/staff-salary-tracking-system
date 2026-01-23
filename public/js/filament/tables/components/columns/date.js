function d({ name: columnName, recordKey, state: initialState }) {
    return {
        error: undefined,
        isLoading: false,
        state: initialState ?? null,   // string in 'YYYY-MM-DD' format usually

        init() {
            Livewire.hook("commit", ({ component, succeed }) => {
                succeed(({ snapshot }) => {
                    this.$nextTick(() => {
                        if (this.isLoading) return;
                        const wireId = this.$root.closest("[wire\\:id]")?.attributes["wire:id"]?.value;
                        if (component.id !== wireId) return;

                        const serverValue = this.getServerState();
                        if (serverValue === undefined || serverValue === this.state) return;

                        this.state = serverValue;
                    });
                });
            });

            this.$watch("state", async (newDate) => {
                const serverDate = this.getServerState();
                if (serverDate === undefined || serverDate === newDate) return;

                this.isLoading = true;

                const response = await this.$wire.updateTableColumnState(
                    columnName,
                    recordKey,
                    newDate   // or { date: newDate } if backend expects object
                );

                this.error = response?.error ?? undefined;

                if (!this.error && this.$refs.serverState) {
                    this.$refs.serverState.value = newDate || "";
                }

                this.isLoading = false;
            });
        },

        getServerState() {
            return this.$refs.serverState?.value || undefined;
        }
    };
}

export { d as default };
