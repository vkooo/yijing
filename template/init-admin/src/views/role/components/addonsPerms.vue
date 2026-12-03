<template>
    <div class="app-container">
        
        <el-drawer title="插件应用权限" 
            :visible.sync="drawerVisible" :direction="'rtl'" 
            :append-to-body="true"
            :modal-append-to-body="false"
             size="50%"
            custom-class="drawer" ref="drawer">
            <div class="vk-drawer__content p-r-10 p-l-10">
                <el-form :model="form" :rules="rules"
                    ref="ruleForm" label-position="top"
                    >
                    <el-form-item label="菜单分配">
                        <el-tree :data="form.modules" show-checkbox default-expand-all node-key="perms" ref="menuRef"
                            @check-change="(data, check) => checkChange(data, check)"
                            @check="(data, check) => handleCheck(data, check)" check-strictly highlight-current
                            :default-checked-keys="form.userPerms">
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
    </div>
</template>
  
<script>
import { getPermsByRoleId, savePermsByRoleId } from "@/api/addons";
import { mapState } from "vuex"

export default {
    props: {
        roleId: {
            type: [Number, String],
            default: 0
        }
    },
    name: "index",
    computed: {
		...mapState('user', ["userInfo"]),
    },
    data() {
        return {
            form: {},
            drawerVisible: false,
            rules: {},
        }
    },
    created() {
        getPermsByRoleId(this.roleId).then(res=>{
            this.form = res.data
        })
    },
    methods: {
        
        checkChange(data, check) {
            let $data = this.$refs.menuRef
            // 父节点操作
            if (data.parent_perms) {
                if (check === true) {
                    // 如果选中，设置父节点为选中
                    $data.setChecked(data.parent_perms, true);
                } else {
                    // 如果取消选中，检查父节点是否该取消选中（可能仍有子节点为选中状态）
                    var parentNode = $data.getNode(data.parent_perms);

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
                        $data.setChecked(data.parent_perms, false);
                }
            }
            // 子节点操作，如果取消选中，取消子节点选中
            if (data.children != null && check === false) {
                for (var j = 0, len = data.children.length; j < len; j++) {
                    var childNode = $data.getNode(data.children[j].perms);
                    if (childNode.checked === true) {
                        $data.setChecked(childNode.data.perms, false);
                    }
                }
            }
        },
        selectChildren(data) {
            let ref = "menuRef"
            data && data.children && data.children.map(item => {
                this.$refs[ref].setChecked(item.perms, true);
                if (data.children) {
                    this.selectChildren(item, ref)
                }
            });
        },
        handleCheck(data, { checkedKeys }) {
            let ref = "menuRef"

            // 节点所对应的对象、节点本身是否被选中、节点的子树中是否有被选中的节点
            //如果为取消
            if (checkedKeys.includes(data.perms)) {
                //如果当前节点有子集
                this.selectChildren(data, ref);
            }
            let $data = this.$refs[ref]
            this.form.userPerms = $data.getCheckedKeys().concat($data.getHalfCheckedKeys());
        },
        submit() {
            this.$refs.ruleForm.validate((valid) => {
                if (valid) {
                    this.form.role_id = this.roleId
                    let api = savePermsByRoleId(this.form)

                    api.then(res => {
                        this.$message({
                            message: "操作成功",
                            type: "success"
                        })
                        this.drawerVisible = false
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
  