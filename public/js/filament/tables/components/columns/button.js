function b({ name: columnName, recordKey, label = "Action", color = "blue" }) {
    return {
        error: undefined,
        isLoading: false,
        label,
        color,

        init() {
            Livewire.hook("commit", ({ component, succeed }) => {
                succeed(({ snapshot, effect }) => {
                    this.$nextTick(() => {
                        if (this.isLoading) return;
                        const currentWireId = this.$root.closest("[wire\\:id]")?.attributes["wire:id"].value;
                        if (component.id !== currentWireId) return;

                        const serverValue = this.getServerState();
                        if (serverValue === undefined) return;
                        // For buttons we usually don't sync back a value → skip or customize
                    });
                });
            });

            // Optional: if your button represents a persisted state (e.g. published/unpublished)
            this.$watch("state", async (newValue) => {
                const serverValue = this.getServerState();
                if (serverValue === undefined || Alpine.raw(newValue) === serverValue) return;

                this.isLoading = true;
                const response = await this.$wire.updateTableColumnState(
                    columnName,
                    recordKey,
                    newValue
                );

                this.error = response?.error ?? undefined;

                if (!this.error && this.$refs.serverState) {
                    this.$refs.serverState.value = newValue ? "1" : "0";
                }

                this.isLoading = false;
            });
        },

        getServerState() {
            if (!this.$refs.serverState) return undefined;
            return ["1", 1, true].includes(this.$refs.serverState.value);
        },

        async handleClick() {
            // If your button toggles a boolean state
            this.state = !this.state;
            // Or if it's a one-time action (no persistent state):
            // await this.$wire.callTableAction(columnName, recordKey);
        }
    };
}

export { b as default };
