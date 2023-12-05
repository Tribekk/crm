<template>
  <div class="controls">
    <div
      v-if="!hasNextPage && isEditable"
      class="inline"
    >
      <yo-button
        @click="save"
        label="Сохранить"
        class-list="btn-primary w-100 sm:w-auto"
      />
    </div>
    <div
      v-if="shouldDisplayHitTheRoadButton"
      v-tooltip="{content: hitTheRoadRestriction.join('<br>'), html: true}"
      class="inline"
    >
      <yo-button
        @click="hitTheRoad"
        :disabled="isHitTheRoadButtonDisabled"
        :label="hitTheRoadButtonLabel"
        class-list="btn-primary w-100 sm:w-auto"
      />
    </div>
    <div
      v-else-if="shouldDisplayNextButton"
      v-tooltip="{content: jumpNextRestrictions.join('<br>'), html: true}"
      class="inline"
    >
      <yo-button
        @click="goToNextPage"
        :disabled="isJumpNextButtonDisabled"
        label="Далее"
        class-list="btn-primary w-100 sm:w-auto"
      />
    </div>
  </div>
</template>

<script>
import YoButton from "@app/components/_ui/YoButton.vue";
import {mapGetters} from "vuex";
import PageService from "@app/service/Page/PageService";
import ApiBidService from "@/js/api/Bid/BidService";
import {BidProcessingStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "Controls",
  components: {YoButton},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isEditable: 'bid/isEditable',
      hasValidationErrorsForPage: 'bid/hasValidationErrorsForPage',
    }),
    hasNextPage() {
      return this.pageService.getNextPage(this.$route.name) !== null;
    },
    shouldDisplayHitTheRoadButton() {
      const allowedStatuses = [
        BidProcessingStatusEnum.FILLING,
        BidProcessingStatusEnum.REFILLING,
      ];

      if (!BidProcessingStatusEnum.from(this.bid.processing_status).in(...allowedStatuses)) {
        return false;
      }

      return this.$route.name === 'client-bid-new-documents' || !this.hasNextPage;
    },
    shouldDisplayNextButton() {
      return this.hasNextPage;
    },
    jumpNextRestrictions() {
      const errors = [];

      if (!this.isEditable) {
        return errors;
      }
      if (!this.isCurrentPageValidationPassed) {
        errors.push('Текущий раздел не заполнен, либо заполнен с ошибками');
      }
      if (this.isPageLinkDisabledByValidation(this.$route.name)) {
        errors.push('Заполните предыдущие разделы');
      }
      return errors;
    },
    hitTheRoadRestriction() {
      return this.jumpNextRestrictions;
    },
    isCurrentPageValidationPassed() {
      return !this.hasValidationErrorsForPage(this.$route.name);
    },
    isJumpNextButtonDisabled() {
      if (!this.isEditable) {
        return false;
      }
      return this.jumpNextRestrictions.length > 0;
    },
    isHitTheRoadButtonDisabled() {
      return this.isJumpNextButtonDisabled;
    },
    hitTheRoadButtonLabel() {
      if (this.hasNextPage) {
        return 'Далее';
      }
      return 'Отправить на рассмотрение';
    }
  },
  data() {
    return {
      pageService: new PageService(this.$store),
    }
  },
  methods: {
    async goToNextPage() {
      const nextPage = this.pageService.getNextPage(this.$route.name);
      if (!nextPage) {
        return;
      }
      await this.$router.push({name: nextPage});
    },
    isPageLinkDisabledByValidation(pageName) {
      return !this.pageService.isPageAvailableByValidation(pageName);
    },
    async save() {
      return ApiBidService.saveBid(this.$store.getters['bid/bid']);
    },
    saveWithLoader() {
      this.$loader.show();
      return this.save()
        .then(() => this.$toast.success('Успешно!'))
        .catch(e => {
          this.$toast.error('Призошла ошибка сохранения заявки');
          throw e;
        })
        .finally(() => this.$loader.hide());
    },
    hitTheRoad() {
      this.$loader.show();
      return this.save()
        .then(() => {
          console.log('asas');
          return ApiBidService.hitTheRoad(this.bid.id, this.bid.selected_banks)
            .then(({processingStatus, attachedBankSlugs}) => {
              this.$store.commit('bid/setBidProcessingStatus', processingStatus);
              this.$store.commit('bid/setAttachedBankSlugs', attachedBankSlugs);

              if (this.hasNextPage) {
                this.goToNextPage();
              }
            })
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Призошла ошибка');
        })
        .finally(() => this.$loader.hide());
    },
  }
}
</script>

<style scoped>
.controls {
  & > * + * {
    margin-left: .5em;
  }
}
</style>
