import commonPadding from "./common-padding.vue"
export const mixin = {
    components: {
        commonPadding
    },
    props: ['data', "index", "isInit"],
    data() {
        return {
            model: {},
            initialization: false,
        }
    },
    watch: {
        model: {
            handler(newVal, oldVal){
                this.$emit("updated", {
                    index: this.index,
                    data: newVal
                })
            },
            deep: true,
            immediate: true,
        },
        isInit: {
            handler(newVal, oldVal){
                if(newVal){
                    this.handleInit()
                }
            },
            deep: true,
            immediate: true,
        },
        data: {
            handler(newVal, oldVal){
                if(newVal){
                    this.model = newVal
                    this.$nextTick(()=>{
                        if(this.$refs.commonPaddingRef){
                            this.$refs.commonPaddingRef.setModel(newVal)
                        }
                    })
                }
            },
            immediate: true,
        },
    },
    methods: {
        handleInit(){

        },
    },
};
  