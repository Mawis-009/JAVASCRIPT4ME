#include <stdio.h>
#include <math.h>
#include <stdlib.h>

#define f(x) (pow(x,3) - 3*x - 5)
#define g(x) (pow(x,2)*3 - 3)
#define E 0.001

int main() {
    float x0, x1, f0, g0;
    
    printf("Enter Initial guess values: ");
    scanf("%f", &x0);
    
lbl1:
    f0 = f(x0);
    g0 = g(x0);
    
    x1 = x0 - (f0/g0);
    
    if (fabs((x1 - x0) / x1) <= E) {
        printf("\n %f is the required root value.", x1);
        exit(0);
    }
    else {
        x0 = x1;
        goto lbl1;
    }
    
    return 0;
}

