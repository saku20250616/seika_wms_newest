<modal v-if="modal.show" @close="modal.show = false" :mode="modal.mode" :callback="modal.callback">
    <h3 slot="header" v-text="modal.title"></h3>
    <p slot="body" v-text="modal.body"></p>
</modal>