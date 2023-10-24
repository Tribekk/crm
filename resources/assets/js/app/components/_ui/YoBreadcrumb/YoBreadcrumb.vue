<template>
  <nav class="yo-breadcrumbs overflow-hidden">
    <ul>
      <slot/>
    </ul>
  </nav>
</template>

<script>
export default {
  name: "YoBreadcrumb",
  props: {},
}
</script>

<style lang="scss">
.yo-breadcrumbs {
  font-size: 1rem;
  flex: 1;
  white-space: nowrap;
  --yo-text-opacity: 1;
  color: rgb(var(--color-slate-500) / var(--yo-text-opacity));

  ul {
    list-style: none;
    align-items: flex-start;
    display: flex;
    flex-wrap: nowrap;
    padding-left: 0;
    justify-content: flex-start;
    margin-bottom: 0;

    li {
      align-items: center;
      display: flex;

      &:first-child a {
        padding-left: 0;
      }

      a {
        align-items: center;
        display: flex;
        justify-content: center;
        padding: 0 0.75em;
        color: inherit;

        &.router-link-active {
          cursor: text;
          --yo-text-opacity: 1;
          color: rgb(var(--color-slate-800) / var(--yo-text-opacity));
        }
      }
    }

    li + li:before {
      color: rgb(var(--color-gray-300));
      content: "/";
    }
  }

}

.dark .yo-breadcrumbs{
  color: rgb(var(--color-darkmode-300));

  ul li a.router-link-active {
    color: rgb(var(--color-darkmode-600));
  }
}
</style>
