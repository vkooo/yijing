<template>
    <el-dialog :visible.sync="dialogVisible" append-to-body title="发布记录" width="90%" >
        <freepublish ref="freepublishRef" :selected="true" @current="(value)=>{
            $emit('current', value)
        }" />
    </el-dialog>
</template>
<script>
import freepublish from "./index";
export default {
    components:{freepublish},
    props:{
        type: {
            type: String,
            default: '',
        },
    },
    data() {
        return{
            dialogVisible: false
        }
    }
}
</script>