<template>
    <el-drawer :title="title" :visible.sync="drawerVisible" :direction="'rtl'" 
        :append-to-body="true"
            size="60%"
        :modal-append-to-body="false" custom-class="drawer" ref="drawer">
        <div class="vk-drawer__content p-r-10 p-l-10">
            <el-form :model="form" :rules="rules" ref="ruleForm" label-position="top">
                <el-form-item label="角色" prop="name">
                    <el-input v-model="form.name" autocomplete="off"></el-input>
                </el-form-item>
                <el-form-item label="状态" prop="status" @change="$forceUpdate()">
                    <el-radio-group v-model="form.status">
                        <el-radio-button :label="1">正常</el-radio-button>
                        <el-radio-button :label="2">禁用</el-radio-button>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="备注" prop="desc">
                    <el-input type="textarea" :autosize="{ minRows: 2, maxRows: 4 }" placeholder="请输入备注"
                        v-model="form.desc">
                    </el-input>
                </el-form-item>
                <el-form-item label="菜单分配">
                    <el-tree :data="menus" show-checkbox default-expand-all node-key="id" ref="menuRef"
                        @check-change="(data, check) => checkChange(data, check)"
                        @check="(data, check) => handleCheck(data, check)" check-strictly highlight-current
                        :default-checked-keys="form.menu_ids">
                        <span class="custom-tree-node" slot-scope="{ node, data }">
                            {{ data.title }}
                        </span>
                    </el-tree>
                </el-form-item>
            </el-form>
            <div class="vk-drawer__footer">
                <el-button @click="drawerVisible = false">取 消</el-button>
                <el-button type="primary" v-throttle="2000" @click="submit">确 定</el-button>
            </div>
        </div>
    </el-drawer>
</template>
  
<script>
import { findById, update, create } from "@/api/auth/role";
import { mapState } from "vuex"

export default {
    name: "index",
    computed: {
		...mapState('user', ["userInfo"]),
    },
    props: {
        roleId: {
            type: [Number, String],
            default: 0
        }
    },
    data() {
        return {
            title: "",
            form: {},
            menus: [],
            rules: {
                name: [
                    { required: true, message: '请输入角色', trigger: 'blur' },
                ],
                status: [
                    { required: true, message: '请选择状态', trigger: 'change' }
                ],
            },
            drawerVisible: false,
        }
    },
    created() {
        findById(this.roleId).then(res => {
            const { menu_ids, data, menus } = res.data
            this.menus = menus
            this.drawerVisible = true
            if(this.roleId){
                this.form = data
            }else{
                this.form = {
                    menu_ids: menu_ids,
                    status: 1
                }
            }
        })
    },
    methods: {
        checkChange(data, check) {
            let $data = this.$refs.menuRef
            // 父节点操作
            if (data.pid) {
                if (check === true) {
                    // 如果选中，设置父节点为选中
                    $data.setChecked(data.pid, true);
                } else {
                    // 如果取消选中，检查父节点是否该取消选中（可能仍有子节点为选中状态）
                    var parentNode = $data.getNode(data.pid);

                    var parentHasCheckedChild = false;
                    for (
                        var i = 0, parentChildLen = parentNode.childNodes.length;
                        i < parentChildLen;
                        i++
                    ) {
                        if (parentNode.childNodes[i].checked === true) {
                            parentHasCheckedChild = true;
                            break;
                        }
                    }
                    if (!parentHasCheckedChild)
                        $data.setChecked(data.pid, false);
                }
            }
            // 子节点操作，如果取消选中，取消子节点选中
            if (data.children != null && check === false) {
                for (var j = 0, len = data.children.length; j < len; j++) {
                    var childNode = $data.getNode(data.children[j].id);
                    if (childNode.checked === true) {
                        $data.setChecked(childNode.data.id, false);
                    }
                }
            }
        },
        selectChildren(data) {
            let ref = "menuRef"
            data && data.children && data.children.map(item => {
                this.$refs[ref].setChecked(item.id, true);
                if (data.children) {
                    this.selectChildren(item, ref)
                }
            });
        },
        handleCheck(data, { checkedKeys }) {
            let ref = "menuRef"

            // 节点所对应的对象、节点本身是否被选中、节点的子树中是否有被选中的节点
            //如果为取消
            if (checkedKeys.includes(data.id)) {
                //如果当前节点有子集
                this.selectChildren(data, ref);
            }
            let $data = this.$refs[ref]
            this.form.menu_ids = $data.getCheckedKeys().concat($data.getHalfCheckedKeys());
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    let api = this.form.id ? update(this.form) : create(this.form)

                    api.then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.drawerVisible = false
                        this.$emit("getList")
                    })
                } else {
                    return false;
                }
            });
        }
    }
}
</script>
  
<style scoped></style>
  