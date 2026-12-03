<template>
    <el-drawer title="编辑商品" :visible.sync="drawerFormVisible" :direction="'rtl'" :append-to-body="true"
        :modal-append-to-body="false" size="86%" custom-class="drawer" ref="drawer">
        <div class="vk-drawer__content p-r-10 p-l-10">
            <el-form :model="form" :rules="rules" ref="ruleForm" label-width="100px">
                <el-tabs v-model="activeName">
                    <el-tab-pane label="商品信息" name="basic">

                        <el-form-item label="商品名称" prop="name">
                            <el-input clear class="selWidth" v-model="form.name" autocomplete="off" />
                        </el-form-item>

                        <el-form-item label="商品分类" prop="category_id">
                            <el-cascader
                                class="selWidth" 
                                v-model="form.category_id"
                                :options="categorys"
                                :props="{
                                    value: 'id',
                                    label: 'name',
                                }"
                            ></el-cascader>
                        </el-form-item>
                        <el-form-item label="商品封面图" prop="pic">
                            <vk-picture-preview :maxCount="1" @change="(e)=>{
                                $set(form, 'pic', e)
                                $forceUpdate()
                            }" ref="picRef"/>
                            <div class="vk-desc">建议尺寸：640×640像素</div>
                        </el-form-item>
                        <el-form-item label="商品轮播图" prop="pics">
                            <vk-picture-preview :maxCount="10" @change="(e)=>{
                                $set(form, 'pics', e)
                                $forceUpdate()
                            }" ref="picsRef" />
                            <div class="vk-desc">建议尺寸：640×640像素</div>
                        </el-form-item>
                        
                        <el-form-item label="主图视频" prop="video">
                            <el-input class="selWidth"  v-model="form.video" autocomplete="off" />

                            <el-upload
                                style="margin-left: 20px; display: inline;"
                                :action="$utils.uploadUrl()"
                                :headers="headers"
                                :show-file-list="false"
                                accept=".mp4"
                                :on-success="(response, file, fileList) => {
                                    const data = response.data.full_url
                                    form.video = data
                                    $forceUpdate()
                                }"
                                :limit="1">
                                <el-button size="small" type="primary">
                                    上传视频
                                    <i class="el-icon-upload el-icon--right"></i>
                                </el-button>
                            </el-upload>
                            <div class="vk-desc">填写视频链接或上传视频，视频链接必须为mp4格式的源链接，视频大小须在50MB以内</div>
                        </el-form-item>

                        <el-form-item label="商品简介" prop="subtitle">
                            <el-input type="textarea" class="selWidth"  v-model="form.subtitle" autocomplete="off" />
                            <div class="vk-desc">在商品详情页标题下面展示卖点信息，建议60字以内</div>
                        </el-form-item>
                        
                        <el-form-item label="单位" prop="unit_name">
                            <el-input class="selWidth" v-model="form.unit_name" maxlength="2" autocomplete="off" />
                        </el-form-item>
                        <el-form-item label="虚拟销量" prop="ficti">
                            <el-input class="selWidth" v-model="form.ficti" type="number" autocomplete="off" />
                        </el-form-item>

                        <el-form-item label="赠送积分" prop="give_score">
                            <el-input class="selWidth" v-model="form.give_score" type="number" autocomplete="off" />
                        </el-form-item>
                        
                        <el-form-item label="状态" prop="status">
                            <el-radio-group v-model="form.status">
                                <el-radio :label="1">上架</el-radio>
                                <el-radio :label="2">下架</el-radio>
                            </el-radio-group>
                        </el-form-item>
                    </el-tab-pane>

                    <el-tab-pane label="规格设置" name="spec">
                        
                        <el-form-item label="规格类型" prop="spec_type">
                            <el-radio-group v-model="form.spec_type">
                                <el-radio :label="0">单规格</el-radio>
                                <el-radio :label="1">多规格</el-radio>
                            </el-radio-group>
                        </el-form-item>
                        
                        <template v-if="form.spec_type == 0">

                            <el-form-item label="售价" prop="sell_price">
                                <el-input class="selWidth" v-model="form.sell_price" autocomplete="off" >
                                    <template slot="append">元</template>
                                </el-input>
                            </el-form-item>
                            <el-form-item label="成本价" prop="cost_price">
                                <el-input class="selWidth" v-model="form.cost_price" type="number" autocomplete="off" >
                                    <template slot="append">元</template>
                                </el-input>
                            </el-form-item>
                            <el-form-item label="市场价" prop="market_price">
                                <el-input class="selWidth" v-model="form.market_price" type="number" autocomplete="off" >
                                    <template slot="append">元</template>
                                </el-input>
                            </el-form-item>
                            
                            <template v-if="form.open_svip_price">
                                <el-divider content-position="center">会员价格</el-divider>
                                <el-form-item
                                    v-for="item in member_levels"
                                    :label="item.name" :key="item.id">
                                    <el-input class="selWidth" v-model="form.svip_price[item.id]" type="number" autocomplete="off" >
                                        <template slot="append">元</template>
                                    </el-input>
                                </el-form-item>
                                <el-divider content-position="center" />
                            </template>
                          
                            <el-form-item label="商品库存" prop="stock">
                                <el-input class="selWidth" v-model="form.stock" type="number" autocomplete="off" >
                                    <template slot="append">{{ form.unit_name }}</template>
                                </el-input>
                            </el-form-item>
                            <el-form-item label="库存预警" prop="stock_warning">
                                <el-input class="selWidth" v-model="form.stock_warning" type="number" autocomplete="off" >
                                    <template slot="append">{{ form.unit_name }}</template>
                                </el-input>
                            </el-form-item>


                            <el-form-item label="商品编码" prop="product_no">
                                <el-input class="selWidth" v-model="form.product_no" autocomplete="off" />
                            </el-form-item>
                            <el-form-item label="商品条形码" prop="barcode">
                                <el-input class="selWidth" v-model="form.barcode" autocomplete="off" />
                            </el-form-item>

                            <el-form-item>
                                <el-button type="success" size="mini" :underline="false"
                                    @click="form.open_svip_price = !form.open_svip_price; $forceUpdate()">
                                    {{ form.open_svip_price? '关闭': '开启' }}会员价
                                </el-button>
                            </el-form-item>
                        </template>

                        <template v-else>
                            <el-form-item label="商品规格" prop="attr">
                                <el-table  border size="small" stripe :data="form.attr" style="width: 100%">
                                    <el-table-column
                                        prop="attr_name"
                                        label="规格分组">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.attr_name" />
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="name"
                                        label="规格名称">
                                        <template slot-scope="scope">
                                            <el-row :gutter="5">
                                                <template  v-for="(item, index) in scope.row.attr_values">
                                                    <el-col :span="20"  :style="{marginTop: '5px'}">
                                                        <el-input size="mini" v-model="item.name" :key="index" />
                                                    </el-col>
                                                    <el-col :span="4"  :style="{marginTop: '5px'}">
                                                        <el-button size="mini" type="danger" @click="()=>{
                                                            if(index > 0){
                                                                scope.row.attr_values.splice(index, 1)
                                                            }
                                                        }">删除</el-button>
                                                    </el-col>
                                                </template>
                                            </el-row>
                                        
                                                
                                            <el-button style="margin-top: 5px;" slot="append" type="warning" size="mini" @click="()=>{
                                                scope.row.attr_values.push({name: ''})
                                            }">添加规格名称</el-button>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="name"
                                        label="操作">
                                        <template slot-scope="scope">
                                            <el-link type="primary" size="mini" icon="el-icon-delete" :underline="false"
                                                @click="()=>{
                                                    form.attr.splice(scope.$index, 1)
                                                }">删除</el-link>
                                        </template>
                                    </el-table-column>
                                </el-table>
                                
                            </el-form-item>
                            <el-form-item>
                                <el-button type="primary" size="mini" :underline="false"
                                    @click="()=>{
                                        if(!form.attr){
                                            form.attr = []
                                        }
                                        form.attr.push({
                                            attr_name: '',
                                            attr_values: [{name: ''}],
                                        })
                                        $forceUpdate()
                                    }">添加新分组
                                </el-button>
                                <el-button type="success" size="mini" :underline="false"
                                    @click="refreshSpec">刷新规格项目表
                                </el-button>
                                <el-button type="success" size="mini" :underline="false"
                                    @click="form.open_svip_price = !form.open_svip_price; $forceUpdate()">
                                    {{ form.open_svip_price? '关闭': '开启' }}会员价
                                </el-button>
                            </el-form-item>


                            <el-form-item prop="attr_value">
                                <el-table border size="small" :data="form.attr_value" style="width: 100%">
                                    <el-table-column
                                        v-for="(attrName, index) in attrList"
                                        :prop="attrName"
                                        :label="attrName" :key="index">
                                        <template slot-scope="scope">
                                            {{ scope.row[attrName] }}
                                        </template>
                                    </el-table-column>

                                    <el-table-column
                                        prop="pic"
                                        label="图片" width="70">
                                        <template slot-scope="scope">
                                            <div @click="()=>{
                                                $vkPicture(function (data) {
                                                    $set(scope.row, 'pic', data.urls[0])
                                                    $forceUpdate()
                                                })
                                            }">
                                                <el-image style="width: 50px; " :src="scope.row.pic" />
                                            </div>
                                        </template>
                                    </el-table-column>

                                    
                                    <el-table-column
                                        prop="sell_price"
                                        label="售价（元）">
                                        <template slot-scope="scope">
                                            <el-input size="mini"  type="number" v-model="scope.row.sell_price"></el-input>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="cost_price"
                                        label="成本价（元）">
                                        <template slot-scope="scope">
                                            <el-input size="mini"  type="number" v-model="scope.row.cost_price"></el-input>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="market_price"
                                        label="市场价（元）">
                                        <template slot-scope="scope">
                                            <el-input size="mini" type="number" v-model="scope.row.market_price"></el-input>
                                        </template>
                                    </el-table-column>
                                    
                                    <el-table-column
                                        v-if="form.open_svip_price"
                                        v-for="item in member_levels"
                                        :prop="'svip_price.' + item.id"
                                        :label="`${item.name}（元）`" :key="item.id">
                                        <template slot-scope="scope">
                                            <el-input size="mini" type="number" v-model="scope.row['svip_price' + item.id]" @input="$forceUpdate()" />
                                        </template>
                                    </el-table-column>

                                    <el-table-column
                                        prop="stock"
                                        :label="`库存（${form.unit_name || ''}）`">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.stock"></el-input>
                                        </template>
                                    </el-table-column>

                                    <el-table-column
                                        prop="stock_warning"
                                        :label="`库存预警（${form.unit_name || ''}）`">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.stock_warning"></el-input>
                                        </template>
                                    </el-table-column>

                                    <el-table-column
                                        prop="spec_no"
                                        label="规格编号">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.spec_no"></el-input>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="barcode"
                                        label="商品条形码">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.barcode"></el-input>
                                        </template>
                                    </el-table-column>

                                    <el-table-column
                                        prop="weight"
                                        label="重量（KG）">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.weight"></el-input>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="volume"
                                        label="体积">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.volume"></el-input>
                                        </template>
                                    </el-table-column>
                                    <el-table-column
                                        prop="give_score"
                                        label="赠积分(个)">
                                        <template slot-scope="scope">
                                            <el-input size="mini" v-model="scope.row.give_score"></el-input>
                                        </template>
                                    </el-table-column>
                                </el-table>

                            </el-form-item>
                        </template>

                    </el-tab-pane>

                    <el-tab-pane label="商品详情" name="detail">
                        <el-form-item label="商品详情" prop="detail">
                            <vk-quill-editor v-model="form.detail" @updateValue="(content)=>{
                                form.detail = content
                            }"/>
                        </el-form-item>
                    </el-tab-pane>

                    <el-tab-pane label="购买权限" name="buyPower">
                        <el-form-item label="显示条件" prop="show_condition_ids">
                            <el-checkbox-group v-model="form.show_condition_ids">
                                <el-checkbox v-for="item in member_levels" :label="item.id" :key="item.id">{{item.name}}</el-checkbox>
                            </el-checkbox-group>
                            <div class="vk-desc"> 可查看商品的用户等级，不勾选默认所有等级</div>
                        </el-form-item>

                        <el-form-item label="购买条件" prop="buy_condition_ids">
                            <el-checkbox-group v-model="form.buy_condition_ids">
                                <el-checkbox v-for="item in member_levels" :label="item.id" :key="item.id">{{item.name}}</el-checkbox>
                            </el-checkbox-group>
                            <div class="vk-desc"> 可购买商品的用户等级，不勾选默认所有等级</div>
                        </el-form-item>

                        <el-form-item label="无权限提示" prop="no_permission">
                            <el-input class="selWidth" placeholder="您没有权限购买该商品" v-model="form.no_permission" autocomplete="off" />
                        </el-form-item>

                        <el-form-item label="无权限跳转" prop="no_permission_path">
                            <el-input class="selWidth" v-model="form.no_permission_path" autocomplete="off" />
                            <div class="vk-desc"> 默认返回上一页</div>
                        </el-form-item>
                    </el-tab-pane>
                    
                    <el-tab-pane label="分销设置" name="commission" v-if="commission.status">
                        <el-form-item>
                            <div class="vk-desc"> 
                                按照会员等级：按照会员等级中设置的提成比例进行提成分配，提成=对应会员等级的提成比例×销售利润×购买数量
                                <br>
                                单独设置提成比例：按照单独设置的提成比例进行提成分配，提成=设置的百分比×销售利润×购买数量
                                <br>
                                单独设置提成金额：按照单独设置的提成金额进行提成分配，提成=提成金额×购买数量
                                <br>
                                分销送积分：分销提成不给佣金而是给积分，得到的积分=提成积分×购买数量
                                <br>
                                * 当商家开启独立收款并且开启商家返款扣除分销佣金时，提成金额比例+平台抽成金额比例不能超过30%（微信支付分账限制）
                            </div>
                        </el-form-item>

                        <el-form-item label="分销设置">
                            <el-radio-group v-model="form.commission_set">
                                <el-radio :label="0">不参与分销</el-radio>
                                <el-radio :label="1">按分销等级</el-radio>
                                <el-radio :label="2">单独设置提成比例</el-radio>
                                <el-radio :label="3">单独设置提成金额</el-radio>
                                <el-radio :label="4">分销送积分</el-radio>
                                <el-radio :label="5">提成比例+积分</el-radio>
                                <el-radio :label="6">提成金额+积分</el-radio>
                            </el-radio-group>
                        </el-form-item>


                        <template v-if="form.commission_set > 1" >
                            <el-form-item v-if="form.commission_set == 2 || form.commission_set == 5" v-for="item in member_levels" :label="item.name" :key="item.id">
                                <el-row :gutter="10">
                                    <el-col :span="6" v-for="i in commission.level"  :key="i">
                                        <el-input type="number" placeholder="请输入比例" v-model="form.commissiondata1[item.id][i]">
                                            <template slot="prepend">{{ i }}级（%）</template>
                                        </el-input>
                                    </el-col>
                                </el-row>
                            </el-form-item>
                            <el-form-item v-if="form.commission_set == 3 || form.commission_set == 6" v-for="item in member_levels" :label="item.name" :key="item.id">
                                <el-row :gutter="10">
                                    <el-col :span="6" v-for="i in commission.level" :key="i">
                                        <el-input type="number" placeholder="请输入金额" v-model="form.commissiondata2[item.id][i]">
                                            <template slot="prepend">{{ i }}级（元）</template>
                                        </el-input>
                                    </el-col>
                                </el-row>
                            </el-form-item>

                            <template v-if="form.commission_set > 3">
                                <el-divider content-position="center">积分</el-divider>
                                <el-form-item v-for="item in member_levels" :label="item.name" :key="item.id">
                                    <el-row :gutter="10">
                                        <el-col :span="6" v-for="i in commission.level" :key="i">
                                            <el-input type="number" placeholder="请输入积分" v-model="form.commissiondata4[item.id][i]">
                                                <template slot="prepend">{{ i }}级</template>
                                            </el-input>
                                        </el-col>
                                    </el-row>
                                </el-form-item>
                            </template>
                            
                        </template>

                    </el-tab-pane>

                    <el-tab-pane label="其他设置" name="more">

                        <el-divider content-position="center">服务</el-divider>

                        <el-form-item label="商品服务" prop="guarantee_ids">
                            <el-checkbox-group v-model="form.guarantee_ids">
                                <el-checkbox v-for="item in guarantees" :label="item.id" :key="item.id">{{item.name}}</el-checkbox>
                            </el-checkbox-group>
                        </el-form-item>
                        
                        <el-form-item label="商品分组" prop="group_ids">
                            <el-checkbox-group v-model="form.group_ids">
                                <el-checkbox v-for="item in groups" :label="item.id" :key="item.id">{{item.name}}</el-checkbox>
                            </el-checkbox-group>
                        </el-form-item>
                        
                        <el-divider content-position="center">购买设置</el-divider>

                        <el-form-item label="起售数量" prop="once_min_count">
                            <el-input class="selWidth"  v-model="form.once_min_count" type="number" autocomplete="off" />
                            <div class="vk-desc"> 默认为0，则不限制起售最小购买件数</div>
                        </el-form-item>

                        <el-form-item label="每单限购" prop="once_max_count">
                            <el-input class="selWidth"  v-model="form.once_max_count" type="number" autocomplete="off" />
                            <div class="vk-desc"> 默认为0，则不限制每单最大购买件数</div>
                        </el-form-item>

                        <el-form-item label="每人限购" prop="max_count">
                            <el-input class="selWidth"  v-model="form.max_count" type="number" autocomplete="off" />
                            <div class="vk-desc"> 默认为0，则不限制每人购买总数</div>
                        </el-form-item>


                        <el-divider content-position="center">分享设置</el-divider>

                        <el-form-item label="分享标题" prop="share_title">
                            <el-input class="selWidth"  v-model="form.share_title" autocomplete="off" />
                            <div class="vk-desc">默认为商品名称</div>
                        </el-form-item>

                        <el-form-item label="分享图标" prop="share_pic">
                            <div class="pic" @click="()=>{
                                $vkPicture(function (data) {
                                    $set(form, 'share_pic', data.urls[0])
                                    $forceUpdate()
                                })
                            }">
                                <el-image style="width: 100px; height: 100px" :src="form.share_pic" />
                            </div>
                            <div class="vk-desc">建议尺寸：400*400像素，默认为商品主图</div>
                        </el-form-item>

                        <el-form-item label="分享描述" prop="share_desc">
                            <el-input class="selWidth" type="textarea" v-model="form.share_desc" autocomplete="off" />
                            <div class="vk-desc">默认为商品简介</div>
                        </el-form-item>

                    </el-tab-pane>
                </el-tabs>

            </el-form>
            <div slot="footer" class="vk-drawer__footer">
                <el-button size="small" v-if="['spec', 'detail', 'buyPower', 'commission', 'more'].indexOf(activeName) > -1" type="info" @click="back">上一步</el-button>
                <el-button size="small" v-if="['basic', 'spec', 'detail', 'buyPower', 'commission'].indexOf(activeName) > -1" type="success" @click="next">下一步</el-button>
                <el-button size="small" type="primary" v-throttle="2000" @click="submit">发 布</el-button>
            </div>
        </div>
    </el-drawer>
</template>


<script>
import { create, update, findById } from "@/api/product";
import { getHeaders } from '@/utils'


export default {
    props: {
        productId: {
            type: [Number, String],
            default: 0
        }
    },
    data() {
        return {
            drawerFormVisible: false,
            title: "",
            form: {},
            member_levels: [],
            categorys: [],
            guarantees: [],
            groups: [],
            commission: {},
            open_svip_price: false,
            rules: {
                name: [
                    { required: true, message: '请输入商品名称', trigger: 'change' }
                ],
                subtitle: [
                    { required: true, message: '请输入商品简介', trigger: 'change' }
                ],
                unit_name: [
                    { required: true, message: '请输入单位', trigger: 'change' }
                ],
                category_id: [
                    { required: true, message: '请选择商品分类', trigger: 'change' }
                ],
                pic: [
                    { required: true, message: '请选择商品封面图', trigger: 'change' }
                ],
                sell_price:  [
                    { required: true, message: '请输入售价', trigger: 'change' }
                ],
                status: [
                    { required: true, message: '请选择状态', trigger: 'change' }
                ],
                spec_type: [
                    { required: true, message: '请选择规格类型', trigger: 'change' }
                ],
                commission_set: [
                    { required: true, message: '请选择是否参与分销', trigger: 'change' }
                ],
            },
            activeName: 'basic'
        }
    },
    created() {
        findById(this.productId).then(res => {
            const { data, member_levels, categorys, commission, guarantees, groups } = res.data
            this.form = data
            this.member_levels = member_levels
            this.categorys = categorys
            this.commission = commission
            this.guarantees = guarantees
            this.groups = groups
            
            this.$nextTick(function(){
                this.$refs.picRef.pics = [data.pic]
                this.$refs.picsRef.pics = data.pics
            })
        })
    },
    computed:{
        headers: function(){
            return getHeaders();
        },
        attrList(){
            let attrList = []
                , attr = this.form.attr
            for(const i in attr){
                const item = attr[i]

                if(item.attr_name){
                    attrList.push(item.attr_name)
                }
            }
            return attrList;
        }
    },
    methods: {
        refreshSpec(){
            const attr = this.form.attr
            if(!attr) this.$throw("请添加新的规格")

            for(const i in attr){
                const item = attr[i]
                if(!item.attr_name){
                    this.$throw("请填写完整的规格")
                }

                item.attr_values.forEach(element => {
                    if(!element.name){
                        this.$throw("请填写完整的规格")
                    }
                });
            }

            this.form.attr_value = this.formatSpecData(this.form.attr);
        },

        formatSpecData(arr) {
            let result = [];
            // 获取每个属性的选项数量
            let optionCounts = arr.map(item => item.attr_values.length);
            // 获取结果的总行数
            let rowCount = optionCounts.reduce((a, b) => a * b, 1);
            // 遍历每一行
            for (let i = 0; i < rowCount; i++) {
                let row = {};
                // 遍历每个属性
                for (let j = 0; j < arr.length; j++) {
                    let optionIndex = Math.floor(i / optionCounts.slice(j + 1).reduce((a, b) => a * b, 1)) % optionCounts[j];
                    row[arr[j].attr_name] = arr[j].attr_values[optionIndex].name;
                }
                row.detail = JSON.parse(JSON.stringify(row))
                result.push(row);
            }
            
            return result;
        },
        back(){
            let activeName = this.activeName
            if(activeName == "spec"){
                this.activeName = "basic"
            }else if(activeName == "detail"){
                this.activeName = "spec"
            }else if(activeName == "buyPower"){
                this.activeName = "detail"
            }else if(activeName == "commission"){
                this.activeName = "buyPower"
            }else if(activeName == "more"){
                this.activeName = this.commission.status? "commission": "buyPower"
            }
            this.$forceUpdate()
        },
        next(){
            let activeName = this.activeName
          
            console.log(activeName)
            if(activeName == "basic"){
                this.$refs.ruleForm.validate((valid) => {
                    if (valid) {
                        this.activeName = "spec"
                    } 
                });
            }else if(activeName == "spec"){
                this.activeName = "detail"
            }else if(activeName == "detail"){
                this.activeName = "buyPower"
            }else if(activeName == "buyPower"){
                this.activeName = this.commission.status? "commission": "more"
            }else if(activeName == "commission"){
                this.activeName = "more"
            }
            this.$forceUpdate()
        },
        submit() {
            let api = !this.form.id? create(this.form): update(this.form)
            api.then(res => {
                this.$message({
                    message: "操作成功",
                    type: "success"
                })
                this.drawerFormVisible = false
                this.$emit("getList")
            })
        },
    }
}
</script>
<style scoped lang="scss">
::v-deep .editor{
    min-height: 20vh !important;
    height: 100% !important;
}
</style>