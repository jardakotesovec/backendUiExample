import BuiComponentBasics from "./BuiComponentBasics.vue";

// Only the component used in the Smarty template has to be registered.
// The components it is composed of are imported in BuiComponentBasics.vue as usual.
pkp.registry.registerComponent("BuiComponentBasics", BuiComponentBasics);
