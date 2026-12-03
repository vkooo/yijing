<template>
  <div>
    <el-drawer title="用户详情" :visible.sync="dialogVisible" :direction="'rtl'" :append-to-body="true"
      :modal-append-to-body="false" size="70%" custom-class="drawer" ref="drawer">
      <div class="vk-drawer__content">
        <div class="vk-head p-r-10 p-l-10">
          <div class="full">
            <img :src="form.avatar" alt="" class="vk-avatar">
            <div class="text">
              <div class="title">{{ form.email }}</div>
            </div>
            <div>
              <el-button type="primary" @click="edit">编辑</el-button>
            </div>
          </div>
          <div>
            <ul class="list">
              <li class="item">
                <div class="title">余额</div>
                <div class="value1">{{ form.money }}元</div>
              </li>
              <li class="item">
                <div class="title">佣金</div>
                <div class="value1">{{ form.commission }}元</div>
              </li>
            </ul>
          </div>
        </div>

        <el-tabs type="border-card"  @tab-click="handleClick">
          <el-tab-pane label="用户信息">
            <div class="vk-section">
              <div class="title">基本资料</div>
              <ul class="list">
                <li class="item">
                  <div>用户ID：</div>
                  <div class="value">
                    {{ form.id }}
                  </div>
                </li>
                <li class="item">
                  <div>昵称：</div>
                  <div class="value">
                    {{ form.nickname }}
                  </div>
                </li>
                <li class="item">
                  <div>真实姓名：</div>
                  <div class="value">
                    {{ form.realname }}
                    <el-tag size="mini">{{ form.is_realname_text }}</el-tag>
                  </div>
                </li>
                <li class="item">
                  <div>手机号：</div>
                  <div class="value">
                    {{ form.mobile }}
                  </div>
                </li>
                <li class="item">
                  <div>Email：</div>
                  <div class="value">
                    {{ form.email }}
                  </div>
                </li>
                <li class="item">
                  <div>邀请码：</div>
                  <div class="value">
                    {{ form.code }}
                  </div>
                </li>
                <li class="item">
                  <div>身份证：</div>
                  <div class="value">
                    {{ form.id_card }}
                  </div>
                </li>
                <li class="item">
                  <div>用户标签：</div>
                  <div class="value member-tags-display">
                    <el-tag v-for="tag in (form.tags || [])" :key="tag" size="mini">
                      {{ tag }}
                    </el-tag>
                    <span v-if="!form.tags || !form.tags.length">-</span>
                  </div>
                </li>
              </ul>
            </div>
            <div class="vk-section">
              <div class="title">Tron地址</div>
              <div class="list">
                <li class="item">
                  <div>到期时间：</div>
                  <div>{{ form.merch_expired_at }}</div>
                </li>
              </div>
            </div>
          </el-tab-pane>
          <el-tab-pane label="卡片管理">
            <div class="vk-section" v-for="item in cards">
              <div class="title">{{ item.type_text }}</div>
              <div class="list">
                <li class="item">
                  <div>卡号：</div>
                  <div>{{ item.card_no }}</div>
                </li>
                <template v-if="item.type == 'visa_virtual' && item.card_info">
                  <li class="item">
                    <div>卡余额：</div>
                    <div>{{ item.card_info.available }} {{ item.card_info.currency }}</div>
                  </li>
                </template>
                <template v-if="item.type == 'visa' && item.card_info">
                  <li class="item">
                    <div>卡余额：</div>
                    <div>{{ item.card_info.availableCredit }}</div>
                  </li>
                  <li class="item">
                    <div>到期时间：</div>
                    <div>{{ item.card_info.expiry }}</div>
                  </li>
                </template>
                <template v-if="item.type == 'speedpay' && item.card_info">
                  <li class="item">
                    <div>卡余额：</div>
                    <div>{{ item.card_info.balance }} {{ item.currency }}</div>
                  </li>
                  <li class="item">
                    <div>可用余额：</div>
                    <div>{{ item.card_info.available }} {{ item.currency }}</div>
                  </li>
                </template>
              </div>
            </div>
          </el-tab-pane>
        </el-tabs>

        <div slot="footer" class="vk-drawer__footer">
          <el-button @click="dialogVisible = false">确 定</el-button>
        </div>
      </div>
    </el-drawer>
    <component :is="currentComponent" :memberId="memberId" ref="componentRef" />
  </div>
</template>

<script>
import { mapState } from "vuex"
import { findById, buildForm, getCards } from "@/api/member";


export default {
  props: {
    memberId: {
      type: [Number, String],
      default: 0
    }
  },
  computed: {
    ...mapState('user', ["userInfo"]),
  },
  data() {
    return {
      dialogVisible: false,
      form: {},
      currentComponent: null,
      cards: [],
    }
  },
  created() {
    findById(this.memberId).then(res => {
      this.form = res.data
    })
    
  },
  methods: {
    handleClick(tab, event){
      if(tab.index == 1){
        getCards({
          memberId: this.memberId
        }).then(res => {
          this.cards = res.data
        })
      }
    },
    edit() {
      this.$dialogForm(buildForm(this.memberId)).then(() => this.getList(""));
    }
  }
}
</script>

<style scoped>
.member-tags-display .el-tag {
  margin: 0 6px 6px 0;
}
</style>
