<template>
    <div>
        <div class="pictrue-acea-row">
            <div  v-if="member_id">
                <div class="pictrue">
                    <el-image :src="avatar" :preview-src-list="[avatar]" />
                    <i class="el-icon-error btndel" 
                        @click="clear"
                    />
                </div>
                <div></div>
                <div>{{ realname || nickname }}（{{ member_id }}）</div>
                <div>手机号：{{ mobile }}</div>
            </div>
            
            <div class="pic" @click="$refs.listsTableRef.dialogVisible = true" v-else>
                <el-image class="pictrue"
                    >
                    <template slot="error">
                        <i class="el-icon-upload2"></i>
                    </template>
                </el-image>
            </div>
        </div>
        <!-- <div style="display: flex;">   
            <div class="pictrue" @click="$refs.listsTableRef.dialogVisible = true">
                <img v-if="avatar" :src="avatar" alt="">
                <i class="el-icon-user" v-else />
            </div>
            <div class="m-l-10">{{ realname || nickname }}</div>
        </div> -->
        <vkMemberTable ref="listsTableRef" @selected="selected" />
    </div>
</template>
<script>
export default {
    props: {
        value: [String, Number],
        member:  {
            type: Object,
            default: ()=> {},
        },
    },
    watch: {
        member: {
            handler(val) {
                if(val){
                    this.member_id = val.id
                    this.avatar = val.avatar
                    this.nickname = val.nickname
                    this.realname = val.realname
                    this.mobile = val.mobile
                }
            },
            immediate: true,
        }
    },
    data() {
        return {
            member_id: 0,
            avatar: "",
            nickname: "",
            realname: "",
            mobile: "",
        }
    },
    methods: {
        clear(row){
            this.member_id = 0
            this.avatar = ""
            this.nickname = ""
            this.realname = ""
            this.mobile = ""
            this.updateValue();
        },
        selected(row){
            this.member_id = row.id
            this.avatar = row.avatar
            this.nickname = row.nickname
            this.realname = row.realname
            this.mobile = row.mobile
            this.updateValue();
        },
        updateValue() {
            this.$emit("input", this.member_id);
            this.$emit("change", {
                member_id: this.member_id,
                avatar: this.avatar,
                nickname: this.nickname,
                realname: this.realname,
                mobile: this.mobile
            });
        }
    }
}
</script>
